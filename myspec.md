## Software Specification: PHP SAST Scanner (OWASP Standard)
1. เป้าหมายของระบบ (Project Objectives)

เพื่อสร้างเครื่องมือวิเคราะห์ Source Code ภาษา PHP แบบ Static Analysis ที่สามารถตรวจพบช่องโหว่ตามรายการ OWASP Top 10 (เช่น SQL Injection, XSS, Insecure Deserialization) โดยไม่ต้องรันโปรแกรม

2. ขอบเขตความสามารถ (Technical Scope)

A. Core Analysis Engine

Abstract Syntax Tree (AST): ระบบต้องสามารถแปลงโค้ด PHP เป็นโครงสร้าง AST เพื่อวิเคราะห์ Logic แทนการใช้ Regular Expression แบบธรรมดา

Taint Analysis: ตรวจสอบเส้นทางของข้อมูลจาก Source (จุดรับ Input เช่น $_GET, $_POST) ไปยัง Sink (จุดที่อันตราย เช่น mysqli_query, echo)

Control Flow Graph (CFG): วิเคราะห์เงื่อนไขและการวนลูปที่อาจส่งผลต่อความปลอดภัย

Data Flow Analysis: ติดตามค่าของตัวแปรตลอดทั้ง Lifecycle

B. OWASP Coverage (Minimum Requirement)

ระบบต้องมี Rule Set สำหรับตรวจจับช่องโหว่ ดังนี้:

Injection: SQL Injection, Command Injection, LDAP Injection.

Broken Access Control: การเรียกใช้ไฟล์ (LFI/RFI) หรือการเข้าถึง Directory ที่ไม่เหมาะสม

Cross-Site Scripting (XSS): การแสดงผลข้อมูลโดยไม่ผ่านการ Sanitization/Encoding

Vulnerable and Outdated Components: ตรวจสอบเวอร์ชันของ Library ใน composer.json เทียบกับฐานข้อมูล CVE

Security Misconfiguration: การเปิด Error Reporting ใน Production หรือการตั้งค่า .env ที่ไม่ปลอดภัย

3. ฟังก์ชันการทำงาน (Functional Requirements)

ฟีเจอร์	รายละเอียด
Multi-version Support	รองรับ PHP 7.4 จนถึง 8.x (รวมถึงการวิเคราะห์ Attributes และ JIT)
Custom Rule Engine	ผู้ใช้สามารถเขียนกฎการตรวจจับเพิ่มเองได้ (เช่น ยามีการใช้ Function เฉพาะในองค์กร)
False Positive Mitigation	ระบบต้องมีกลไก Mark ข้อยกเว้น (Ignore flag) สำหรับโค้ดที่ตรวจสอบแล้วว่าปลอดภัย
Integration	รองรับการรันผ่าน CLI เพื่อเชื่อมต่อกับ CI/CD Pipeline (GitHub Actions, GitLab CI)
4. การแสดงผลและรายงาน (Reporting)

รายงานต้องสอดคล้องกับมาตรฐาน SARIF (Static Analysis Results Interchange Format) โดยประกอบด้วย:

Severity Levels: แบ่งระดับความรุนแรง (Critical, High, Medium, Low, Info)

CWE Mapping: ระบุหมายเลข Common Weakness Enumeration (CWE) ที่เกี่ยวข้อง

Remediation Guidance: คำแนะนำเบื้องต้นในการแก้ไขโค้ดให้ปลอดภัย

Evidence: ระบุบรรทัดของโค้ด (Line number) และไฟล์ที่พบปัญหา

5. สถาปัตยกรรมที่แนะนำ (Proposed Stack)

Language: PHP (โดยใช้ Library nikic/php-parser) หรือ Go/Python เพื่อประสิทธิภาพ

Rule Engine: YAML-based rules (คล้ายกับ Semgrep) เพื่อให้ง่ายต่อการแก้ไข

Output Format: JSON, HTML, และ SARIF