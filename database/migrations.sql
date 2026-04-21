
CREATE TABLE quiz_history (
 id INT AUTO_INCREMENT PRIMARY KEY,
 topic VARCHAR(255),
 score INT,
 total_questions INT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
