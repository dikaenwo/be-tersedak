-- =============================================
-- Tersedak Care Database Schema
-- =============================================

-- Create database
CREATE DATABASE IF NOT EXISTS tersedak_care;
USE tersedak_care;

-- =============================================
-- Users Table
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Quizzes Table (Pre-test & Post-test)
-- =============================================
CREATE TABLE IF NOT EXISTS quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    type ENUM('pre', 'post') NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Questions Table
-- =============================================
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    question_text TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_answer ENUM('a', 'b', 'c', 'd') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Quiz Attempts Table
-- =============================================
CREATE TABLE IF NOT EXISTS quiz_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score DECIMAL(5,2) DEFAULT NULL,
    total_questions INT DEFAULT 0,
    correct_count INT DEFAULT 0,
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Quiz Answers Table
-- =============================================
CREATE TABLE IF NOT EXISTS quiz_answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attempt_id INT NOT NULL,
    question_id INT NOT NULL,
    selected_answer ENUM('a', 'b', 'c', 'd') NOT NULL,
    is_correct TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (attempt_id) REFERENCES quiz_attempts(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Sample Data: Pre-test Quiz
-- =============================================
INSERT INTO quizzes (title, type, description) VALUES
('Pre-Test Pengetahuan Tersedak', 'pre', 'Quiz untuk mengukur pengetahuan awal tentang penanganan anak tersedak'),
('Post-Test Pengetahuan Tersedak', 'post', 'Quiz untuk mengukur peningkatan pengetahuan setelah mempelajari materi');

-- =============================================
-- Sample Questions for Pre-test
-- =============================================
INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_answer) VALUES
(1, 'Apa tanda utama anak yang mengalami tersedak?', 'Anak menangis keras', 'Anak tidak bisa batuk, berbicara, atau bernapas', 'Anak muntah-muntah', 'Anak demam tinggi', 'b'),
(1, 'Teknik apa yang digunakan untuk menangani bayi (di bawah 1 tahun) yang tersedak?', 'Heimlich maneuver', 'Back blows dan chest thrusts', 'CPR segera', 'Memberikan air minum', 'b'),
(1, 'Berapa kali back blows yang diberikan pada bayi tersedak?', '3 kali', '5 kali', '7 kali', '10 kali', 'b'),
(1, 'Posisi yang benar saat memberikan back blows pada bayi adalah?', 'Bayi telentang di pangkuan', 'Bayi tengkurap dengan kepala lebih rendah dari tubuh', 'Bayi duduk tegak', 'Bayi berdiri', 'b'),
(1, 'Apa yang TIDAK boleh dilakukan saat anak tersedak?', 'Memberikan tepukan di punggung', 'Memasukkan jari ke mulut secara membabi buta', 'Menelepon ambulans', 'Melakukan chest thrusts', 'b'),
(1, 'Kapan harus menghubungi layanan darurat saat anak tersedak?', 'Setelah berhasil mengeluarkan benda', 'Jika anak masih bisa batuk', 'Jika anak tidak sadarkan diri atau teknik pertolongan tidak berhasil', 'Setelah anak minum air', 'c'),
(1, 'Heimlich maneuver direkomendasikan untuk anak usia berapa?', 'Di bawah 6 bulan', 'Di bawah 1 tahun', 'Di atas 1 tahun', 'Hanya untuk dewasa', 'c'),
(1, 'Jika anak tersedak dan masih bisa batuk dengan kuat, apa yang harus dilakukan?', 'Segera lakukan Heimlich maneuver', 'Dorong anak untuk terus batuk', 'Berikan air minum', 'Tepuk punggung keras-keras', 'b'),
(1, 'Dimana posisi tangan saat melakukan Heimlich maneuver pada anak?', 'Di dada anak', 'Di perut anak, di atas pusar dan di bawah tulang dada', 'Di punggung anak', 'Di leher anak', 'b'),
(1, 'Makanan apa yang paling sering menyebabkan tersedak pada anak?', 'Nasi', 'Kacang-kacangan, anggur, dan permen', 'Sayuran rebus', 'Bubur', 'b');

-- =============================================
-- Sample Questions for Post-test (sama dengan pre-test untuk perbandingan)
-- =============================================
INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_answer) VALUES
(2, 'Apa tanda utama anak yang mengalami tersedak?', 'Anak menangis keras', 'Anak tidak bisa batuk, berbicara, atau bernapas', 'Anak muntah-muntah', 'Anak demam tinggi', 'b'),
(2, 'Teknik apa yang digunakan untuk menangani bayi (di bawah 1 tahun) yang tersedak?', 'Heimlich maneuver', 'Back blows dan chest thrusts', 'CPR segera', 'Memberikan air minum', 'b'),
(2, 'Berapa kali back blows yang diberikan pada bayi tersedak?', '3 kali', '5 kali', '7 kali', '10 kali', 'b'),
(2, 'Posisi yang benar saat memberikan back blows pada bayi adalah?', 'Bayi telentang di pangkuan', 'Bayi tengkurap dengan kepala lebih rendah dari tubuh', 'Bayi duduk tegak', 'Bayi berdiri', 'b'),
(2, 'Apa yang TIDAK boleh dilakukan saat anak tersedak?', 'Memberikan tepukan di punggung', 'Memasukkan jari ke mulut secara membabi buta', 'Menelepon ambulans', 'Melakukan chest thrusts', 'b'),
(2, 'Kapan harus menghubungi layanan darurat saat anak tersedak?', 'Setelah berhasil mengeluarkan benda', 'Jika anak masih bisa batuk', 'Jika anak tidak sadarkan diri atau teknik pertolongan tidak berhasil', 'Setelah anak minum air', 'c'),
(2, 'Heimlich maneuver direkomendasikan untuk anak usia berapa?', 'Di bawah 6 bulan', 'Di bawah 1 tahun', 'Di atas 1 tahun', 'Hanya untuk dewasa', 'c'),
(2, 'Jika anak tersedak dan masih bisa batuk dengan kuat, apa yang harus dilakukan?', 'Segera lakukan Heimlich maneuver', 'Dorong anak untuk terus batuk', 'Berikan air minum', 'Tepuk punggung keras-keras', 'b'),
(2, 'Dimana posisi tangan saat melakukan Heimlich maneuver pada anak?', 'Di dada anak', 'Di perut anak, di atas pusar dan di bawah tulang dada', 'Di punggung anak', 'Di leher anak', 'b'),
(2, 'Makanan apa yang paling sering menyebabkan tersedak pada anak?', 'Nasi', 'Kacang-kacangan, anggur, dan permen', 'Sayuran rebus', 'Bubur', 'b');
