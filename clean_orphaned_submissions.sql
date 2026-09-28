-- ========================================================
-- Morning IT: Clean Orphaned Submissions
-- Run this in phpMyAdmin if you want to clean broken records
-- ========================================================

DELETE FROM `job_submissions` WHERE `user_id` NOT IN (SELECT `id` FROM `users`);
