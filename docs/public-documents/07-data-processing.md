# Data Processing Notice

Effective Date: 2026-12-29 | Contact: hello@emplowise.com

## TL;DR
- Emplowise acts as data controller only for inquiries and contracted HR engagements.
- EmploStart candidate documents remain processed locally on the user's own device by default.
- Hosting providers (Vercel, GitHub Pages) process basic request metadata for delivery and security.
- Cross-border transfers apply only when using external hosting or opt-in cloud AI providers.

## 1. Processing Categories
- Website Inquiries: contact name, email, company, and message text.
- Hosting Telemetry: IP address, HTTP headers, and status logs managed by Vercel / GitHub Pages.
- Opt-In AI Prompts: redacted prompt text transmitted only when AI mode is explicitly enabled.

## 2. Sub-Processors
We keep external infrastructure minimal: Vercel (hosting and optional serverless routes), GitHub (source hosting and static fallback), and Web3Forms (contact/audit form relay when configured).

## 3. Cross-Border Transparency
Hosting infrastructure and optional AI providers operate outside Pakistan. Only minimum necessary data is transmitted under provider security terms and HTTPS transport.
