# AI as a Feature Policy

Effective Date: 2026-12-29 | Contact: hello@emplowise.com

## TL;DR
- AI is strictly OFF by default across both EmploStart and Emplowise.
- Every core tool works deterministically offline without any AI key.
- Server-held AI keys are gated by an explicit deployment switch (EMPLOSTART_ALLOW_SERVER_AI).
- PII redaction masks emails, phone numbers, and ID patterns before cloud prompt transmission.

## 1. Deterministic Default
All parsing, ATS keyword checks, LinkedIn SMO audits, and readiness bands execute locally via deterministic rules.

## 2. Opt-In AI Routing
When enabled by you or your self-hosted deployment, requests may route via Google Gemini (gemini-3.5-flash-lite), Groq, OpenRouter, Hugging Face, or local Ollama (127.0.0.1:11434).

## 3. Anti-Hallucination & Redaction
AI prompts forbid inventing salaries, metrics, or client claims. When Redact PII is active (default ON), sensitive contact identifiers are masked prior to leaving the browser.
