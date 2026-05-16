<?php

class RecruiterOutreach extends Model {

    public function send(int $recruiterId, int $seekerId, string $message, ?int $jobId = null): int {
        return $this->insert(
            'INSERT INTO recruiter_outreach (recruiter_id, seeker_id, job_id, message)
             VALUES (?, ?, ?, ?)',
            'iiis',
            [$recruiterId, $seekerId, $jobId, $message]
        );
    }

    public function findByRecruiter(int $recruiterId): array {
        return $this->rows(
            'SELECT ro.*, u.name AS seeker_name, u.email AS seeker_email,
                    sp.headline, j.title AS job_title
             FROM recruiter_outreach ro
             JOIN users u ON u.id = ro.seeker_id
             LEFT JOIN seeker_profiles sp ON sp.user_id = ro.seeker_id
             LEFT JOIN jobs j ON j.id = ro.job_id
             WHERE ro.recruiter_id = ?
             ORDER BY ro.sent_at DESC',
            'i', [$recruiterId]
        );
    }

    public function findForSeeker(int $seekerId): array {
        return $this->rows(
            'SELECT ro.*, u.name AS recruiter_name, u.email AS recruiter_email,
                    rp.agency_name, j.title AS job_title
             FROM recruiter_outreach ro
             JOIN users u ON u.id = ro.recruiter_id
             LEFT JOIN recruiter_profiles rp ON rp.user_id = ro.recruiter_id
             LEFT JOIN jobs j ON j.id = ro.job_id
             WHERE ro.seeker_id = ?
             ORDER BY ro.sent_at DESC',
            'i', [$seekerId]
        );
    }

    public function markRead(int $id, int $seekerId): void {
        $this->execute(
            'UPDATE recruiter_outreach SET status = "read"
             WHERE id = ? AND seeker_id = ? AND status = "sent"',
            'ii', [$id, $seekerId]
        );
    }

    public function markResponded(int $id, int $seekerId): void {
        $this->execute(
            'UPDATE recruiter_outreach SET status = "responded"
             WHERE id = ? AND seeker_id = ?',
            'ii', [$id, $seekerId]
        );
    }

    public function unreadCount(int $seekerId): int {
        return (int)$this->scalar(
            'SELECT COUNT(*) FROM recruiter_outreach WHERE seeker_id = ? AND status = "sent"',
            'i', [$seekerId]
        );
    }
}
