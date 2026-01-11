# Tersedak Care API

API Backend untuk aplikasi edukasi kesehatan **Tersedak Care** - platform pembelajaran penanganan anak tersedak berbasis web.

## 🚀 Quick Start

### Requirements
- PHP 7.4+ atau PHP 8.x
- MySQL 5.7+ atau 8.x
- Apache dengan mod_rewrite enabled

### Installation

1. **Clone repository**
```bash
git clone https://github.com/your-username/be-tersedak.git
cd be-tersedak
```

2. **Import database**
```sql
mysql -u root -p < database.sql
```

3. **Konfigurasi database** (edit `config/database.php` jika perlu)
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'tersedak_care');
define('DB_USER', 'root');
define('DB_PASS', '');
```

4. **Jalankan server**
```bash
# Menggunakan Laragon/XAMPP/MAMP
# Atau PHP built-in server:
php -S localhost:8000
```

---

## 📁 Project Structure

```
be-tersedak/
├── api/
│   ├── auth/
│   │   ├── register.php    # POST - Register user
│   │   ├── login.php       # POST - Login user
│   │   └── me.php          # GET - Get current user
│   └── quiz/
│       ├── list.php        # GET - List all quizzes
│       ├── questions.php   # GET - Get quiz questions
│       ├── start.php       # POST - Start quiz attempt
│       ├── submit.php      # POST - Submit answers
│       ├── results.php     # GET - Get quiz results
│       ├── create.php      # POST - Create new quiz
│       ├── update.php      # PUT - Update quiz
│       ├── delete.php      # DELETE - Delete quiz
│       └── question/
│           ├── add.php     # POST - Add question(s)
│           ├── update.php  # PUT - Update question
│           └── delete.php  # DELETE - Delete question
├── config/
│   ├── database.php        # Database configuration
│   └── cors.php            # CORS headers
├── helpers/
│   ├── response.php        # JSON response helpers
│   └── jwt.php             # JWT token handling
├── middleware/
│   └── auth.php            # Authentication middleware
├── database.sql            # Database schema
└── .htaccess              # Apache configuration
```

---

## 🔐 Authentication

API menggunakan **JWT (JSON Web Token)** untuk autentikasi.

### Header Authorization
```
Authorization: Bearer <your_jwt_token>
```

### Token Expiry
Token berlaku selama **24 jam** setelah login.

---

## 📚 API Endpoints

### Base URL
```
http://localhost/be-tersedak/api
```

---

## 🔑 Auth Endpoints

### 1. Register User

Mendaftarkan user baru.

**Endpoint:** `POST /auth/register.php`

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123"
}
```

**Success Response (201):**
```json
{
    "success": true,
    "message": "Registrasi berhasil",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "created_at": "2026-01-11 15:00:00"
        }
    }
}
```

**Error Response (400):**
```json
{
    "success": false,
    "message": "Email sudah terdaftar"
}
```

**Validation Errors:**
- `name` - wajib diisi
- `email` - wajib diisi, format email valid
- `password` - wajib diisi, minimal 6 karakter

---

### 2. Login

Autentikasi user dan mendapatkan JWT token.

**Endpoint:** `POST /auth/login.php`

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Login berhasil",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "created_at": "2026-01-11 15:00:00"
        },
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
        "expires_in": 86400
    }
}
```

**Error Response (401):**
```json
{
    "success": false,
    "message": "Email atau password salah"
}
```

---

### 3. Get Current User

Mendapatkan data user yang sedang login.

**Endpoint:** `GET /auth/me.php`

**Headers:** `Authorization: Bearer <token>` *(required)*

**Success Response (200):**
```json
{
    "success": true,
    "message": "Data user berhasil diambil",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "created_at": "2026-01-11 15:00:00"
        }
    }
}
```

**Error Response (401):**
```json
{
    "success": false,
    "message": "Token tidak valid atau sudah kadaluarsa."
}
```

---

## 📝 Quiz Endpoints

### 4. List Quizzes

Mendapatkan daftar semua quiz yang tersedia.

**Endpoint:** `GET /quiz/list.php`

**Query Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `type` | string | No | Filter by type: `pre` atau `post` |

**Example:** `GET /quiz/list.php?type=pre`

**Success Response (200):**
```json
{
    "success": true,
    "message": "Daftar quiz berhasil diambil",
    "data": {
        "quizzes": [
            {
                "id": 1,
                "title": "Pre-Test Pengetahuan Tersedak",
                "type": "pre",
                "description": "Quiz untuk mengukur pengetahuan awal tentang penanganan anak tersedak",
                "created_at": "2026-01-11 14:49:59",
                "question_count": 10
            },
            {
                "id": 2,
                "title": "Post-Test Pengetahuan Tersedak",
                "type": "post",
                "description": "Quiz untuk mengukur peningkatan pengetahuan setelah mempelajari materi",
                "created_at": "2026-01-11 14:49:59",
                "question_count": 10
            }
        ]
    }
}
```

---

### 5. Get Quiz Questions

Mendapatkan daftar pertanyaan untuk quiz tertentu.

**Endpoint:** `GET /quiz/questions.php`

**Query Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `quiz_id` | integer | Yes | ID quiz yang ingin diambil |

**Example:** `GET /quiz/questions.php?quiz_id=1`

**Success Response (200):**
```json
{
    "success": true,
    "message": "Pertanyaan quiz berhasil diambil",
    "data": {
        "quiz": {
            "id": 1,
            "title": "Pre-Test Pengetahuan Tersedak",
            "type": "pre",
            "description": "Quiz untuk mengukur pengetahuan awal tentang penanganan anak tersedak"
        },
        "questions": [
            {
                "id": 1,
                "question_text": "Apa tanda utama anak yang mengalami tersedak?",
                "option_a": "Anak menangis keras",
                "option_b": "Anak tidak bisa batuk, berbicara, atau bernapas",
                "option_c": "Anak muntah-muntah",
                "option_d": "Anak demam tinggi"
            },
            {
                "id": 2,
                "question_text": "Teknik apa yang digunakan untuk menangani bayi (di bawah 1 tahun) yang tersedak?",
                "option_a": "Heimlich maneuver",
                "option_b": "Back blows dan chest thrusts",
                "option_c": "CPR segera",
                "option_d": "Memberikan air minum"
            }
        ],
        "total_questions": 10
    }
}
```

**Error Response (404):**
```json
{
    "success": false,
    "message": "Quiz tidak ditemukan"
}
```

---

### 6. Start Quiz Attempt

Memulai sesi pengerjaan quiz baru.

**Endpoint:** `POST /quiz/start.php`

**Headers:** `Authorization: Bearer <token>` *(required)*

**Request Body:**
```json
{
    "quiz_id": 1
}
```

**Success Response (201):**
```json
{
    "success": true,
    "message": "Quiz dimulai",
    "data": {
        "attempt_id": 1,
        "quiz": {
            "id": 1,
            "title": "Pre-Test Pengetahuan Tersedak",
            "type": "pre",
            "description": "Quiz untuk mengukur pengetahuan awal tentang penanganan anak tersedak"
        },
        "questions": [
            {
                "id": 1,
                "question_text": "Apa tanda utama anak yang mengalami tersedak?",
                "option_a": "Anak menangis keras",
                "option_b": "Anak tidak bisa batuk, berbicara, atau bernapas",
                "option_c": "Anak muntah-muntah",
                "option_d": "Anak demam tinggi"
            }
        ],
        "total_questions": 10
    }
}
```

> **Note:** Simpan `attempt_id` untuk digunakan saat submit jawaban.

---

### 7. Submit Quiz Answers

Mengirimkan jawaban quiz dan mendapatkan skor.

**Endpoint:** `POST /quiz/submit.php`

**Headers:** `Authorization: Bearer <token>` *(required)*

**Request Body:**
```json
{
    "attempt_id": 1,
    "answers": [
        { "question_id": 1, "answer": "b" },
        { "question_id": 2, "answer": "b" },
        { "question_id": 3, "answer": "b" },
        { "question_id": 4, "answer": "b" },
        { "question_id": 5, "answer": "b" },
        { "question_id": 6, "answer": "c" },
        { "question_id": 7, "answer": "c" },
        { "question_id": 8, "answer": "b" },
        { "question_id": 9, "answer": "b" },
        { "question_id": 10, "answer": "b" }
    ]
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Quiz berhasil diselesaikan",
    "data": {
        "attempt_id": 1,
        "quiz_title": "Pre-Test Pengetahuan Tersedak",
        "quiz_type": "pre",
        "score": 80,
        "total_questions": 10,
        "correct_count": 8,
        "wrong_count": 2,
        "percentage": "80%"
    }
}
```

**Error Response (400):**
```json
{
    "success": false,
    "message": "Quiz sudah diselesaikan sebelumnya"
}
```

---

### 8. Get Quiz Results

Mendapatkan riwayat dan hasil pengerjaan quiz user.

**Endpoint:** `GET /quiz/results.php`

**Headers:** `Authorization: Bearer <token>` *(required)*

**Query Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `attempt_id` | integer | No | Untuk detail attempt tertentu |

#### Get All Attempts

**Example:** `GET /quiz/results.php`

**Success Response (200):**
```json
{
    "success": true,
    "message": "Riwayat quiz berhasil diambil",
    "data": {
        "attempts": [
            {
                "id": 2,
                "quiz_id": 2,
                "quiz_title": "Post-Test Pengetahuan Tersedak",
                "quiz_type": "post",
                "score": "90.00",
                "total_questions": 10,
                "correct_count": 9,
                "started_at": "2026-01-11 15:10:00",
                "completed_at": "2026-01-11 15:15:00"
            },
            {
                "id": 1,
                "quiz_id": 1,
                "quiz_title": "Pre-Test Pengetahuan Tersedak",
                "quiz_type": "pre",
                "score": "80.00",
                "total_questions": 10,
                "correct_count": 8,
                "started_at": "2026-01-11 15:00:00",
                "completed_at": "2026-01-11 15:05:00"
            }
        ],
        "total_attempts": 2,
        "comparison": {
            "pre_test_score": 80,
            "post_test_score": 90,
            "improvement": 10,
            "improvement_percentage": 12.5,
            "status": "meningkat"
        }
    }
}
```

#### Get Specific Attempt Detail

**Example:** `GET /quiz/results.php?attempt_id=1`

**Success Response (200):**
```json
{
    "success": true,
    "message": "Detail hasil quiz",
    "data": {
        "attempt": {
            "id": 1,
            "quiz_title": "Pre-Test Pengetahuan Tersedak",
            "quiz_type": "pre",
            "score": 80,
            "total_questions": 10,
            "correct_count": 8,
            "started_at": "2026-01-11 15:00:00",
            "completed_at": "2026-01-11 15:05:00"
        },
        "answers": [
            {
                "question_id": 1,
                "selected_answer": "b",
                "is_correct": 1,
                "question_text": "Apa tanda utama anak yang mengalami tersedak?",
                "option_a": "Anak menangis keras",
                "option_b": "Anak tidak bisa batuk, berbicara, atau bernapas",
                "option_c": "Anak muntah-muntah",
                "option_d": "Anak demam tinggi",
                "correct_answer": "b"
            }
        ]
    }
}
```

---

## 🛠️ Quiz Management Endpoints

> **Note:** Semua endpoint manajemen quiz memerlukan autentikasi.

### 9. Create Quiz

Membuat quiz baru dengan pertanyaan (opsional).

**Endpoint:** `POST /quiz/create.php`

**Headers:** `Authorization: Bearer <token>` *(required)*

**Request Body:**
```json
{
    "title": "Quiz Baru",
    "type": "pre",
    "description": "Deskripsi quiz",
    "questions": [
        {
            "question_text": "Pertanyaan 1?",
            "option_a": "Jawaban A",
            "option_b": "Jawaban B",
            "option_c": "Jawaban C",
            "option_d": "Jawaban D",
            "correct_answer": "b"
        }
    ]
}
```

**Success Response (201):**
```json
{
    "success": true,
    "message": "Quiz berhasil dibuat",
    "data": {
        "quiz": {
            "id": 3,
            "title": "Quiz Baru",
            "type": "pre",
            "description": "Deskripsi quiz",
            "created_at": "2026-01-11 15:20:00"
        },
        "questions_added": 1
    }
}
```

---

### 10. Update Quiz

Mengupdate informasi quiz.

**Endpoint:** `PUT /quiz/update.php` atau `POST /quiz/update.php`

**Headers:** `Authorization: Bearer <token>` *(required)*

**Request Body:**
```json
{
    "quiz_id": 1,
    "title": "Judul Baru",
    "type": "post",
    "description": "Deskripsi baru"
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Quiz berhasil diupdate",
    "data": {
        "quiz": {
            "id": 1,
            "title": "Judul Baru",
            "type": "post",
            "description": "Deskripsi baru",
            "created_at": "2026-01-11 14:49:59",
            "question_count": 10
        }
    }
}
```

---

### 11. Delete Quiz

Menghapus quiz (hanya jika belum ada pengerjaan).

**Endpoint:** `DELETE /quiz/delete.php` atau `POST /quiz/delete.php`

**Headers:** `Authorization: Bearer <token>` *(required)*

**Request Body:**
```json
{
    "quiz_id": 3
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Quiz berhasil dihapus",
    "data": {
        "deleted_quiz": {
            "id": 3,
            "title": "Quiz Baru",
            "type": "pre",
            "description": "Deskripsi quiz"
        }
    }
}
```

**Error Response (400):**
```json
{
    "success": false,
    "message": "Quiz tidak dapat dihapus karena sudah memiliki 5 pengerjaan. Hapus history pengerjaan terlebih dahulu atau arsipkan quiz ini."
}
```

---

## 📝 Question Management Endpoints

### 12. Add Question(s)

Menambahkan pertanyaan ke quiz (single atau bulk).

**Endpoint:** `POST /quiz/question/add.php`

**Headers:** `Authorization: Bearer <token>` *(required)*

**Single Question:**
```json
{
    "quiz_id": 1,
    "question_text": "Pertanyaan baru?",
    "option_a": "Opsi A",
    "option_b": "Opsi B",
    "option_c": "Opsi C",
    "option_d": "Opsi D",
    "correct_answer": "a"
}
```

**Bulk Insert:**
```json
{
    "quiz_id": 1,
    "questions": [
        {
            "question_text": "Pertanyaan 1?",
            "option_a": "A1",
            "option_b": "B1",
            "option_c": "C1",
            "option_d": "D1",
            "correct_answer": "b"
        },
        {
            "question_text": "Pertanyaan 2?",
            "option_a": "A2",
            "option_b": "B2",
            "option_c": "C2",
            "option_d": "D2",
            "correct_answer": "c"
        }
    ]
}
```

**Success Response (201):**
```json
{
    "success": true,
    "message": "Pertanyaan berhasil ditambahkan",
    "data": {
        "quiz_id": 1,
        "questions_added": 2,
        "questions": [
            {
                "id": 21,
                "question_text": "Pertanyaan 1?",
                "correct_answer": "b"
            },
            {
                "id": 22,
                "question_text": "Pertanyaan 2?",
                "correct_answer": "c"
            }
        ]
    }
}
```

---

### 13. Update Question

Mengupdate pertanyaan tertentu.

**Endpoint:** `PUT /quiz/question/update.php` atau `POST /quiz/question/update.php`

**Headers:** `Authorization: Bearer <token>` *(required)*

**Request Body:**
```json
{
    "question_id": 1,
    "question_text": "Pertanyaan yang diupdate?",
    "option_a": "Opsi A baru",
    "correct_answer": "c"
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Pertanyaan berhasil diupdate",
    "data": {
        "question": {
            "id": 1,
            "quiz_id": 1,
            "question_text": "Pertanyaan yang diupdate?",
            "option_a": "Opsi A baru",
            "option_b": "Anak tidak bisa batuk, berbicara, atau bernapas",
            "option_c": "Anak muntah-muntah",
            "option_d": "Anak demam tinggi",
            "correct_answer": "c",
            "created_at": "2026-01-11 14:49:59"
        }
    }
}
```

---

### 14. Delete Question

Menghapus pertanyaan dari quiz.

**Endpoint:** `DELETE /quiz/question/delete.php` atau `POST /quiz/question/delete.php`

**Headers:** `Authorization: Bearer <token>` *(required)*

**Request Body:**
```json
{
    "question_id": 21
}
```

**Success Response (200):**
```json
{
    "success": true,
    "message": "Pertanyaan berhasil dihapus",
    "data": {
        "deleted_question": {
            "id": 21,
            "question_text": "Pertanyaan 1?",
            "quiz_title": "Pre-Test Pengetahuan Tersedak"
        }
    }
}
```

---

## 🔄 Frontend Implementation Example

### JavaScript (Fetch API)

```javascript
const API_BASE = 'http://localhost/be-tersedak/api';

// Helper function
async function apiRequest(endpoint, options = {}) {
    const token = localStorage.getItem('token');
    
    const config = {
        headers: {
            'Content-Type': 'application/json',
            ...(token && { 'Authorization': `Bearer ${token}` })
        },
        ...options
    };
    
    const response = await fetch(`${API_BASE}${endpoint}`, config);
    return response.json();
}

// Register
async function register(name, email, password) {
    return apiRequest('/auth/register.php', {
        method: 'POST',
        body: JSON.stringify({ name, email, password })
    });
}

// Login
async function login(email, password) {
    const result = await apiRequest('/auth/login.php', {
        method: 'POST',
        body: JSON.stringify({ email, password })
    });
    
    if (result.success) {
        localStorage.setItem('token', result.data.token);
        localStorage.setItem('user', JSON.stringify(result.data.user));
    }
    
    return result;
}

// Get Quiz List
async function getQuizzes(type = null) {
    const query = type ? `?type=${type}` : '';
    return apiRequest(`/quiz/list.php${query}`);
}

// Start Quiz
async function startQuiz(quizId) {
    return apiRequest('/quiz/start.php', {
        method: 'POST',
        body: JSON.stringify({ quiz_id: quizId })
    });
}

// Submit Quiz
async function submitQuiz(attemptId, answers) {
    return apiRequest('/quiz/submit.php', {
        method: 'POST',
        body: JSON.stringify({ attempt_id: attemptId, answers })
    });
}

// Get Results
async function getResults(attemptId = null) {
    const query = attemptId ? `?attempt_id=${attemptId}` : '';
    return apiRequest(`/quiz/results.php${query}`);
}
```

### Usage Example

```javascript
// Login
const loginResult = await login('john@example.com', 'password123');
console.log(loginResult);

// Get pre-test quiz
const quizzes = await getQuizzes('pre');
const preTestQuiz = quizzes.data.quizzes[0];

// Start quiz
const attempt = await startQuiz(preTestQuiz.id);
const attemptId = attempt.data.attempt_id;
const questions = attempt.data.questions;

// User answers questions...
const answers = questions.map(q => ({
    question_id: q.id,
    answer: 'b' // user's selected answer
}));

// Submit
const result = await submitQuiz(attemptId, answers);
console.log(`Score: ${result.data.score}%`);

// Get all results with comparison
const history = await getResults();
console.log(history.data.comparison);
```

---

## ❌ Error Responses

### General Error Format

```json
{
    "success": false,
    "message": "Error message here"
}
```

### HTTP Status Codes

| Code | Description |
|------|-------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request (validation error) |
| 401 | Unauthorized (invalid/expired token) |
| 404 | Not Found |
| 405 | Method Not Allowed |
| 500 | Internal Server Error |

---

## 📋 Database Schema

### Tables

- **users** - Data user
- **quizzes** - Daftar quiz (pre-test/post-test)
- **questions** - Pertanyaan quiz
- **quiz_attempts** - History pengerjaan quiz
- **quiz_answers** - Jawaban user per soal

### ERD

```
users (1) ──────< quiz_attempts (N) >────── quizzes (1)
                       │
                       │
                       ▼
                 quiz_answers (N) >────── questions (1)
```

---

## 🧪 Testing

Akses `http://localhost/be-tersedak/test.php` untuk menjalankan automated test semua endpoint.

---

## 📄 License

MIT License

---

## 👨‍💻 Author

Tersedak Care Team - 2026
