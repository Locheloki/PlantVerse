# PlantVerse API Reference

## Overview

Complete API endpoints and usage guide for the PlantVerse Laravel application.

## Base URL

```
http://localhost:8000
```

## Authentication

Currently, the application uses a session-based approach with the first user (demo@plantverse.com) for demonstration. In production, implement Laravel's built-in authentication.

## Response Format

All responses include:

- **Success**: HTTP 200, with data
- **Client Error**: HTTP 4xx, with error message
- **Server Error**: HTTP 5xx, with error details

## Endpoints

### Dashboard

#### Get Dashboard

```
GET /dashboard
```

**Response**: Blade template with user stats, plant overview, and upcoming care tasks

**Data Included**:

- User PVT balance
- Care consistency percentage
- Plant count
- Upcoming care tasks (top 5)

---

### Plants

#### List All Plants

```
GET /my-plants
```

**Response**: Blade view with plant grid

**Query Parameters**: None

**Displays**:

- Plant card grid
- Care consistency bars
- Plant status (healthy/neglected)
- Link to details

---

#### Show Add Plant Form

```
GET /my-plants/add
```

**Response**: Blade form

**Form Fields**:

- `name` (required): Plant name
- `species` (required): Botanical species
- `photo` (optional): Image file
- `care_recommendations` (optional): Care notes

---

#### Create New Plant

```
POST /my-plants
```

**Request Body** (Form Data):

```
name: "Monstera Deliciosa"
species: "Monstera deliciosa"
photo: [File]
care_recommendations: "Bright indirect light"
```

**Response**: Redirect to plant detail page

**Created Data**:

- Plant record
- 3 default care tasks (Water, Sunlight, Fertilize)

**Errors**:

- 422: Validation error (missing required fields)

---

#### Get Plant Details

```
GET /my-plants/{id}
```

**URL Parameters**:

- `id` (required): Plant ID

**Response**: Blade template with:

- Plant image and info
- Care consistency gauge
- Care task schedule
- Care advice section

**Includes**:

- All care tasks with status
- Last completion dates
- Quick action buttons

**Errors**:

- 404: Plant not found

---

#### Identify Plant from Photo

```
POST /my-plants/{id}/identify
```

**URL Parameters**:

- `id` (required): Plant ID

**Request Body** (Form Data):

```
photo: [File]
```

**Response** (JSON):

```json
{
  "success": true,
  "data": {
    "species": "Monstera deliciosa",
    "commonName": "Swiss Cheese Plant",
    "careRecommendations": "..."
  }
}
```

**Requires**: Gemini API key configured

**Errors**:

- 400: Identification failed
- 422: No photo provided
- 500: API error

---

#### Log Care Task

```
POST /my-plants/{plantId}/log-care/{taskType}
```

**URL Parameters**:

- `plantId` (required): Plant ID
- `taskType` (required): 'Water' | 'Sunlight' | 'Fertilize'

**Response**: Redirect back with success message

**Updates**:

- Task `last_completed` → now
- User `pvt_balance` += 10

**Errors**:

- 404: Plant or task not found

---

#### Get Care Advice

```
POST /plants/{plantId}/care-advice
```

**URL Parameters**:

- `plantId` (required): Plant ID

**Request Body** (JSON):

```json
{
  "question": "Why are the leaves turning yellow?",
  "location": "New York",
  "environmental_factors": "Low light, humid"
}
```

**Response** (JSON):

```json
{
  "success": true,
  "advice": "Yellow leaves typically indicate..."
}
```

**Requires**: Gemini API key

**Errors**:

- 400: AI request failed
- 422: Invalid input
- 500: API error

---

### Milestones

#### List Milestones

```
GET /milestones
```

**Response**: Blade template with milestone grid

**Displays**:

- Milestone title and description
- Progress bars
- Completion status
- Achievement badges

**Data**:

- User's milestones only
- Sorted by progress

---

### Shop

#### Get Shop/Rewards

```
GET /shop
```

**Response**: Blade template with reward cards

**Displays**:

- Reward grid
- PVT cost
- Eligibility status
- Redemption buttons

**Includes**:

- User PVT balance (header)
- Eligibility alert if balance < 100

---

#### Redeem Reward

```
POST /shop/redeem/{rewardId}
```

**URL Parameters**:

- `rewardId` (required): Reward ID

**Response**: Redirect back with success/error message

**Updates**:

- User `pvt_balance` -= reward cost

**Errors**:

- 400: Insufficient balance
- 404: Reward not found

**Messages**:

- Success: "You redeemed {Reward Name}!"
- Error: "Insufficient PVT balance"

---

## Data Models

### User

```
{
  id: integer,
  name: string,
  email: string (unique),
  pvt_balance: integer,
  on_time_care_percentage: integer (0-100),
  created_at: timestamp,
  updated_at: timestamp
}
```

### Plant

```
{
  id: integer,
  user_id: integer (FK → User),
  name: string,
  species: string,
  photo_url: string (nullable),
  care_consistency: integer (0-100),
  is_neglected: boolean,
  created_at: timestamp,
  updated_at: timestamp
}
```

### CareTask

```
{
  id: integer,
  plant_id: integer (FK → Plant),
  type: enum('Water', 'Sunlight', 'Fertilize'),
  frequency_days: integer,
  last_completed: timestamp,
  created_at: timestamp,
  updated_at: timestamp
}
```

### Milestone

```
{
  id: integer,
  user_id: integer (FK → User),
  title: string,
  description: string (nullable),
  progress: integer,
  target: integer,
  is_completed: boolean,
  created_at: timestamp,
  updated_at: timestamp
}
```

### Reward

```
{
  id: integer,
  title: string,
  description: string (nullable),
  pvt_cost: integer,
  icon: string,
  image_hint: string (nullable),
  created_at: timestamp,
  updated_at: timestamp
}
```

---

## Error Responses

### 404 Not Found

```json
{
  "message": "Not Found"
}
```

### 422 Unprocessable Entity (Validation Error)

```json
{
  "message": "Validation failed",
  "errors": {
    "name": ["The name field is required."]
  }
}
```

### 400 Bad Request

```json
{
  "success": false,
  "error": "Plant identification failed"
}
```

### 500 Internal Server Error

```json
{
  "message": "Internal Server Error"
}
```

---

## Usage Examples

### Example 1: Add a Plant

```bash
curl -X POST http://localhost:8000/my-plants \
  -F "name=My Plant" \
  -F "species=Monstera deliciosa" \
  -F "photo=@plant.jpg"
```

### Example 2: Log Care Activity

```bash
curl -X POST http://localhost:8000/my-plants/1/log-care/Water \
  -d ""
```

### Example 3: Get Care Advice

```bash
curl -X POST http://localhost:8000/plants/1/care-advice \
  -H "Content-Type: application/json" \
  -d '{
    "question": "Why are leaves yellowing?",
    "location": "New York",
    "environmental_factors": "Low light"
  }'
```

---

## Rate Limiting

Currently no rate limiting configured. In production, implement:

```php
// In routes/web.php
Route::middleware('throttle:60,1')->group(function () {
    // API routes
});
```

---

## Caching

None currently implemented. For production:

```php
// Cache plant list
Cache::remember('plants:' . $userId, 3600, function () {
    return Plant::where('user_id', $userId)->get();
});
```

---

## Validation Rules

### Plant Creation

```
name: required|string|max:255
species: required|string|max:255
photo: nullable|image|mimes:jpeg,png,jpg,gif|max:5120
care_recommendations: nullable|string
```

### Care Advice

```
question: required|string|max:1000
location: nullable|string|max:255
environmental_factors: nullable|string|max:255
```

---

## Pagination

Currently no pagination implemented. Future enhancement:

```php
// Get paginated plants
$plants = Plant::paginate(12);
```

---

## Filtering & Sorting

Future features to implement:

```
GET /my-plants?sort=care_consistency&order=desc
GET /my-plants?filter=neglected
GET /milestones?completed=false
```

---

## Webhooks

Not implemented. Future enhancement for third-party integrations.

---

## SDK/Client Library

No official SDK. Use your framework's HTTP client:

**JavaScript/TypeScript**:

```javascript
fetch("/plants/1/care-advice", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({ question: "..." }),
});
```

**PHP**:

```php
use Illuminate\Support\Facades\Http;

Http::post('/plants/1/care-advice', [
    'question' => 'Why are the leaves yellow?'
]);
```

---

## CORS

Not configured. To enable CORS for external clients:

1. Install `laravel/cors`
2. Configure `config/cors.php`
3. Add middleware

---

## Changelog

### v1.0 (February 5, 2026)

- Initial Laravel conversion
- 5 controllers with 20+ routes
- Database models with relationships
- Blade templating
- TailwindCSS styling
- Gemini AI integration
- Complete demo data

---

## Support

For API issues:

1. Check application logs in `storage/logs/`
2. Verify database connection
3. Confirm Gemini API key is set
4. Review Laravel error messages

---

**Last Updated**: February 5, 2026
**Version**: 1.0
