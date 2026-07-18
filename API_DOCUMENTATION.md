# Movie Tracker API Documentation

## Base URL
```
http://localhost:8000/api
```

## Authentication

### Login
```http
POST /api/login
Content-Type: application/json

{
    "email": "robin@admin.com",
    "password": "password123",
    "device_name": "mobile-app"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "Rabiul Islam Robin",
            "email": "robin@admin.com"
        },
        "token": "1|abc123...",
        "token_type": "Bearer"
    }
}
```

### Use Token
Add the token to all protected requests:
```
Authorization: Bearer {token}
```

---

## Watchlist Endpoints

### Get All Movies
```http
GET /api/watchlist
Authorization: Bearer {token}

Query Parameters:
- year: Filter by year (default: current year)
- status: Filter by status (Done, Watching, Pending)
- ott: Filter by OTT platform
- search: Search by name
- sort: Sort order (newest, oldest, name, rating)
- per_page: Items per page (default: 20)
```

### Get Single Movie
```http
GET /api/watchlist/{id}
Authorization: Bearer {token}
```

### Add Movie
```http
POST /api/watchlist
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "Stranger Things",
    "associated_year": 2024,
    "session": 1,
    "genre": "Sci-Fi, Horror",
    "episodes": "01-08",
    "release_date": "2016-07-15",
    "language": "en",
    "ott_platform": "Netflix",
    "watch_status": "Done",
    "rating": 9,
    "watched_date": "2024-01-15",
    "remark_link": "https://imdb.com/title/tt1234567"
}
```

### Update Movie
```http
PUT /api/watchlist/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "rating": 10,
    "watch_status": "Done"
}
```

### Delete Movie
```http
DELETE /api/watchlist/{id}
Authorization: Bearer {token}
```

### Search Movies
```http
GET /api/watchlist/search?q=stranger
Authorization: Bearer {token}
```

### Get Movies by Year
```http
GET /api/watchlist/year/2024
Authorization: Bearer {token}
```

### Get Movies by Status
```http
GET /api/watchlist/status/Done
Authorization: Bearer {token}
```

---

## Dashboard Endpoints

### Get Stats
```http
GET /api/dashboard/stats
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "total": 45,
        "done": 30,
        "watching": 10,
        "pending": 5,
        "average_rating": 7.8,
        "rated_count": 35,
        "years": [2024, 2023, 2022],
        "completion_rate": 66.7
    }
}
```

### Get Top Rated
```http
GET /api/dashboard/top-rated
Authorization: Bearer {token}
```

### Get OTT Stats
```http
GET /api/dashboard/ott-stats
Authorization: Bearer {token}
```

### Get Monthly Stats
```http
GET /api/dashboard/monthly-stats
Authorization: Bearer {token}
```

---

## Export Endpoints

### Export as CSV
```http
GET /api/export/csv?year=2024
Authorization: Bearer {token}
```

### Export as JSON
```http
GET /api/export/json?year=2024
Authorization: Bearer {token}
```

---

## User Endpoints

### Get Current User
```http
GET /api/user
Authorization: Bearer {token}
```

### Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

---

## Error Responses

### 401 Unauthorized
```json
{
    "success": false,
    "message": "Invalid credentials"
}
```

### 404 Not Found
```json
{
    "success": false,
    "message": "Movie/Series not found"
}
```

### 422 Validation Error
```json
{
    "message": "The name field is required.",
    "errors": {
        "name": ["The name field is required."]
    }
}
```

---

## Mobile App Integration Example

### Flutter/Dart
```dart
class ApiService {
    String? _token;
    
    Future<void> login(String email, String password) async {
        final response = await http.post(
            Uri.parse('http://your-domain.com/api/login'),
            body: {'email': email, 'password': password, 'device_name': 'mobile'}
        );
        
        final data = jsonDecode(response.body);
        _token = data['data']['token'];
    }
    
    Future<List<dynamic>> getMovies() async {
        final response = await http.get(
            Uri.parse('http://your-domain.com/api/watchlist'),
            headers: {'Authorization': 'Bearer $_token'}
        );
        
        final data = jsonDecode(response.body);
        return data['data'];
    }
}
```

### React Native
```javascript
const API_URL = 'http://your-domain.com/api';

export const api = {
    login: async (email, password) => {
        const response = await fetch(`${API_URL}/login`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({email, password, device_name: 'mobile'})
        });
        return response.json();
    },
    
    getMovies: async (token) => {
        const response = await fetch(`${API_URL}/watchlist`, {
            headers: {Authorization: `Bearer ${token}`}
        });
        return response.json();
    }
};
```
