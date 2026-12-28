# Data Deletion Policy

Effective Date: 2026-12-29 | Contact: hello@emplowise.com

## TL;DR
- Delete all local EmploStart data instantly via Settings -> Remove All My Data.
- Delete individual context notes or uploaded file summaries on command inside the app.
- Request deletion of any email or HR audit inquiry by writing to hello@emplowise.com.
- EmploStart stores zero server-side candidate profiles by default.

## 1. Local Browser Erasure
Triggering Remove All My Data wipes vault entries, tool memory, avatar data URLs, social links, swipe answers, and preferences from localStorage and IndexedDB immediately.

## 2. Inquiry & Email Deletion
Send a deletion request from the email address used for your inquiry to hello@emplowise.com. We remove inquiry records unless legal or accounting retention is required.

## 3. Optional Self-Hosted Sync
If you self-host Supabase sync, deleting your account cascades removal across candidate_vaults, candidate_documents, and pilot_runs under Row-Level Security (RLS).
