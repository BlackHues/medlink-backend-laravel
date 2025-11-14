# Hospital Workflow Implementation

## Complete Workflow Steps

1. **Register & Verify License** ✅ (Frontend needed - license upload)
2. **Post Job Requirement** ✅ (Already implemented)
3. **View Doctor Applications** ✅ (Backend ready, frontend screen needed)
4. **Select Doctor(s)** ✅ (Backend ready, frontend screen needed)
5. **Pay (Funds → Admin Escrow)** ✅ (Backend ready, frontend integration needed)
6. **Session Completed** ✅ (Backend ready, frontend confirmation needed)
7. **Confirm Job** ✅ (Backend ready, frontend screen needed)
8. **Rate Doctor** ✅ (Backend ready, frontend screen needed)

## Database Migrations

Run these migrations to set up the new tables:

```bash
cd doctor_backend
php artisan migrate
```

### New Tables Created:
- `job_applications` - Doctor applications for job requirements
- `job_sessions` - Scheduled and completed job sessions
- `payments` - Payment tracking with escrow functionality
- `ratings` - Hospital and doctor ratings
- Updated `hospitals` table with license verification fields

## API Endpoints

### Get Applications for a Job Requirement
```
GET /api/hospital/requirements/{requirementId}/applications
Authorization: Bearer {token}
```

Response:
```json
{
  "applications": [
    {
      "id": 1,
      "doctor_id": 1,
      "status": "pending",
      "cover_letter": "...",
      "proposed_rate": 500.00,
      "available_date": "2025-01-20",
      "doctor": {
        "id": 1,
        "name": "Dr. John Doe",
        "specialization": "Cardiology",
        ...
      }
    }
  ],
  "requirement": {...}
}
```

### Select Doctors and Create Session with Payment
```
POST /api/hospital/select-doctors
Authorization: Bearer {token}
Content-Type: application/json

{
  "job_requirement_id": 1,
  "doctor_ids": [1, 2],
  "session_date": "2025-01-20",
  "start_time": "09:00",
  "end_time": "17:00",
  "payment_amount": 1000.00,
  "payment_method": "card"
}
```

### Confirm Session Completion
```
POST /api/hospital/sessions/{sessionId}/confirm
Authorization: Bearer {token}
```

### Rate Doctor
```
POST /api/hospital/rate-doctor
Authorization: Bearer {token}
Content-Type: application/json

{
  "job_session_id": 1,
  "rating": 5,
  "review": "Excellent doctor!"
}
```

### Get All Sessions
```
GET /api/hospital/sessions
Authorization: Bearer {token}
```

## Frontend Screens Needed

1. **Applications View Screen** - View all doctor applications for a job requirement
2. **Select Doctors Screen** - Select doctors and process payment/escrow
3. **Sessions Management Screen** - View and manage job sessions
4. **Rate Doctor Screen** - Rate doctors after job completion

## Workflow Flow

1. Hospital posts job requirement ✅
2. Doctors apply to job requirement (needs doctor-side implementation)
3. Hospital views applications (new endpoint ready)
4. Hospital selects doctors and pays (payment goes to escrow)
5. Job session is scheduled
6. After session, both parties confirm completion
7. Payment is released from escrow when both confirm
8. Hospital rates the doctor

## Next Steps

1. Run migrations: `php artisan migrate`
2. Test backend endpoints using Postman/Thunder Client
3. Implement frontend screens for viewing applications, selecting doctors, and rating



