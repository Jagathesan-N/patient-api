# Patient Management REST API (Core PHP + MySQL)

A simple, framework-free REST API for managing patient records. Built to demonstrate
core REST concepts: routing, HTTP verbs, JSON I/O, status codes, and middleware.

## 📁 Project Structure

```
patient-api/
│
├── api/
│   ├── index.php                    # Main router (all requests enter here)
│   ├── config/
│   │   └── database.php             # mysqli connection
│   ├── controllers/
│   │   └── PatientController.php    # Request handling + validation
│   ├── models/
│   │   └── Patient.php              # DB queries (prepared statements)
│   ├── middlewares/
│   │   └── JsonMiddleware.php       # Forces JSON, CORS, parses body
│   └── helpers/
│       └── Response.php             # Consistent JSON response format
│
├── .htaccess                        # Rewrites /api/* to index.php
├── database.sql                     # Schema + sample data
└── README.md
```

## ⚙️ Setup Instructions

1. **Copy the project** into your web server root:
   - WAMP: `C:\wamp64\www\patient-api`
   - XAMPP: `C:\xampp\htdocs\patient-api`

2. **Enable mod_rewrite** in Apache (`httpd.conf`) and make sure `AllowOverride All`
   is set for your `htdocs`/`www` directory, then restart Apache.

3. **Create the database**: import `database.sql` via phpMyAdmin or:
   ```bash
   mysql -u root -p < database.sql
   ```

4. **Update DB credentials** if needed in `api/config/database.php`
   (defaults: host `localhost`, user `root`, password empty).

5. **Test it's running**: visit
   ```
   http://localhost/patient-api/api/patients
   ```
   You should see a JSON list of patients.

## 🔄 API Endpoints

| Method | Endpoint              | Description        |
|--------|------------------------|---------------------|
| GET    | /api/patients          | Get all patients   |
| GET    | /api/patients/{id}     | Get patient by ID  |
| POST   | /api/patients          | Add new patient    |
| PUT    | /api/patients/{id}     | Update patient     |
| DELETE | /api/patients/{id}     | Delete patient     |

## 📦 Response Format

Every response follows the same shape:
```json
{
  "status": true,
  "message": "Patient created successfully",
  "data": []
}
```

## 🧪 Testing with Postman

**Create a patient**
```
POST http://localhost/patient-api/api/patients
Content-Type: application/json

{
  "name": "Arun Kumar",
  "age": 35,
  "gender": "Male",
  "phone": "9876543210"
}
```
→ `201 Created`

**Get all patients**
```
GET http://localhost/patient-api/api/patients
```
→ `200 OK`

**Get one patient**
```
GET http://localhost/patient-api/api/patients/1
```
→ `200 OK` or `404 Not Found`

**Update a patient**
```
PUT http://localhost/patient-api/api/patients/1
Content-Type: application/json

{
  "name": "Arun Kumar",
  "age": 36,
  "gender": "Male",
  "phone": "9876543210"
}
```
→ `200 OK`

**Delete a patient**
```
DELETE http://localhost/patient-api/api/patients/1
```
→ `200 OK`

## ✅ Status Codes Used

| Code | Meaning                         |
|------|----------------------------------|
| 200  | OK — request succeeded          |
| 201  | Created — resource added        |
| 400  | Bad Request — validation failed |
| 404  | Not Found — resource missing    |
| 405  | Method Not Allowed              |
| 500  | Server Error                    |

## 🧠 Design Notes

- **Routing**: `.htaccess` rewrites all `/api/*` calls to `api/index.php`, which
  parses the path into `resource` and `id`, then dispatches to the controller.
- **Middleware**: `JsonMiddleware` runs first on every request — sets JSON headers,
  handles CORS preflight, and safely decodes the JSON request body.
- **Model layer**: All SQL lives in `Patient.php` using **prepared statements**
  (protection against SQL injection). Controllers never touch SQL directly.
- **Validation**: `PatientController` validates required fields, data types, and
  phone number format before hitting the database.
