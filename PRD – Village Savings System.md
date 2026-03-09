PRD – Village Savings System

Project Name: Village Savings Management System
Version: 1.0
Target Release: Q2 2026
Document Owner: Product Team

1. Executive Summary

Village Savings Management System เป็นระบบสำหรับบริหาร กองทุนออมทรัพย์หมู่บ้าน / กลุ่มออมทรัพย์ชุมชน

ระบบช่วยจัดการ

สมาชิก

เงินฝาก

เงินกู้

การชำระหนี้

ดอกเบี้ย

รายงานการเงิน

เป้าหมายคือทำให้การบริหารกองทุน โปร่งใส ตรวจสอบได้ และลดงานเอกสาร

2. Goals
Primary Goals

จัดการสมาชิกกองทุน

บันทึกเงินฝากสมาชิก

จัดการเงินกู้

คำนวณดอกเบี้ยอัตโนมัติ

สร้างรายงานทางการเงิน

Success Metrics
Metric	Target
จำนวนสมาชิก	500+
เวลาบันทึกธุรกรรม	< 5 วินาที
ความถูกต้องบัญชี	100%
เวลาสร้างรายงาน	< 3 วินาที
3. User Roles
Role	Description
Admin	ผู้ดูแลระบบ
Treasurer	เหรัญญิก
Committee	กรรมการ
Member	สมาชิก
4. System Overview

Modules

Village Savings System
│
├ Member Management
├ Savings Management
├ Loan Management
├ Loan Repayment
├ Accounting
├ Reports
└ System Admin
5. Core Features
5.1 Member Management

จัดการข้อมูลสมาชิก

Features

สมัครสมาชิก

แก้ไขข้อมูล

ระงับสมาชิก

ดูประวัติการเงิน

Member Fields
Field	Type
member_id	UUID
member_code	string
name	string
phone	string
address	text
join_date	date
status	active/inactive
5.2 Savings Management

จัดการการฝากเงิน

Functions

ฝากเงิน

ถอนเงิน

ดูยอดคงเหลือ

ประวัติธุรกรรม

Savings Types
Type	Description
deposit	ฝาก
withdraw	ถอน
Savings Table
Field
id
member_id
amount
type
transaction_date
note
5.3 Loan Management

สมาชิกสามารถยื่นกู้เงิน

Loan Process
Member Request
      ↓
Committee Approval
      ↓
Loan Creation
      ↓
Installment Schedule
Loan Fields
Field	Type
loan_id	UUID
member_id	FK
loan_amount	decimal
interest_rate	decimal
term_months	integer
start_date	date
status	pending/active/closed
5.4 Loan Repayment

ระบบจัดการการผ่อนชำระ

Repayment Fields
Field
payment_id
loan_id
installment_no
principal
interest
total_payment
paid_date
5.5 Interest Calculation

ดอกเบี้ยคำนวณแบบ

Flat Rate
Interest = Loan Amount × Interest Rate × Months
Example

Loan: 10,000
Rate: 6%
Term: 12 months

Interest

10000 × 0.06 = 600

Total Payable

10600

Monthly

883.33
5.6 Accounting

ระบบบัญชีพื้นฐาน

Ledger Types
Ledger
Savings
Loans
Interest
Expenses
5.7 Reports

ระบบต้องมีรายงาน

Financial Reports

รายงานเงินฝาก

รายงานเงินกู้

รายงานดอกเบี้ย

รายงานกำไร

Member Reports

สมาชิกทั้งหมด

สมาชิกที่มีหนี้

6. Dashboard

Dashboard แสดงข้อมูลสำคัญ

Metrics

จำนวนสมาชิก

เงินกองทุนทั้งหมด

เงินกู้คงเหลือ

รายได้ดอกเบี้ย

Charts ใช้

Chart.js

7. Database Design

Tables

users
roles
members
savings
loans
loan_payments
transactions
settings
audit_logs
8. API Endpoints

ตัวอย่าง API

Members
GET /api/members
POST /api/members
PUT /api/members/{id}
DELETE /api/members/{id}
Savings
POST /api/savings/deposit
POST /api/savings/withdraw
GET /api/savings/history
Loans
POST /api/loans/apply
POST /api/loans/approve
GET /api/loans
9. Security
Authentication

ใช้

Login

Password hashing

Session

Authorization

Role Based Access Control

Admin
Treasurer
Committee
Member
10. Non-Functional Requirements
Requirement	Description
Performance	รองรับ 100 concurrent users
Availability	99.5% uptime
Security	HTTPS
Backup	Daily
11. Tech Stack

Backend

Laravel

Frontend

Tailwind CSS

Alpine.js

Database

MySQL

Charts

Chart.js

12. Future Enhancements
Phase 2

Mobile App

QR Payment

LINE Notification

Integration

LINE Notify

13. Development Roadmap
Phase 1 (Month 1)

Member Management

Savings

Phase 2 (Month 2)

Loan System

Repayment

Phase 3 (Month 3)

Reports

Dashboard

14. Risks
Risk	Mitigation
ข้อมูลผิดพลาด	Validation
ผู้ใช้ไม่เข้าใจระบบ	Training
ข้อมูลสูญหาย	Backup