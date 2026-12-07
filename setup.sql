CREATE TABLE IF NOT EXISTS chat (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    message TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO chat (username, password, message) VALUES
    ('Joe', '$2y$10$VLt.qLexxFGVcO.MBCbvLe5VQyFWcjEY2XbAWGuZIeoVmLN5wuSSO', ''),
    ('Moses', '$2y$10$VXhTUXcEH3l6AP2I/DF2KOso.w16i9j3yj6mGfXHGIM0E2.cUfoYW', ''),
    ('Alice', '$2y$10$zDudhn0CoETDkOpxqZHWHuWkXG7cMJZlSplDRRQ8hNbiIlttM7C4m', ''),
    ('Bob', '$2y$10$SIaqbVc3LAagdETkcyGBZOVWSRjG.wHnW9rJm1dgK1ytBFokNWuR2', '')
ON DUPLICATE KEY UPDATE username = chat.username;
