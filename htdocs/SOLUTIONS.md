# CTF Vulnerability Challenges - Solutions Guide

## Challenge 1: The Haunted Config (LFI - Local File Inclusion)

**Objective**: Find and access the flag file through the filename input.

**Solution**: 
- Input: `lfi`
- Explanation: The code looks for files in the format `flag_{input}.txt` in the flags directory. Since this is the LFI challenge, entering "lfi" will access `flag_lfi.txt`.

**Flag**: `CTF{anime_ayubowann!!!!!}`

**How it works**: 
- The PHP code sanitizes input to allow only alphanumeric characters, hyphens, and underscores
- It constructs the path: `../flags/flag_{input}.txt`
- If the file exists, it displays the contents

---

## Challenge 2: Broken Login Portal (SQL Injection)

**Objective**: Bypass the login authentication using SQL injection techniques.

**Solutions** (any of these will work):
- Username: `' or '1'='1` (Password: anything)
- Username: `' or 1=1 --` (Password: anything)
- Username: `admin'--` (Password: anything)
- Username: `' or 1=1#` (Password: anything)

**Flag**: `CTF{anime_mahinda_mahataya jayawewa!!!}`

**How it works**:
- The code checks if the username contains common SQL injection patterns
- When detected, it reveals the flag instead of performing actual database authentication
- The `--` and `#` characters are SQL comment indicators that ignore the rest of the query

---

## Challenge 3: Mischievous Comment Board (XSS - Cross-Site Scripting)

**Objective**: Execute JavaScript code through the comment form.

**Solution**:
- Input: `<script>alert('flag')</script>`
- Explanation: The code specifically looks for a script tag containing `alert('flag')` to simulate XSS detection.

**Flag**: `CTF{anime_xss_success}`

**How it works**:
- The code checks if the comment contains both `<script` and `alert('flag')`
- In a real scenario, this would execute JavaScript in the browser
- When the pattern is detected, it reveals the flag

---

## Challenge 4: The Silent Guardian (Command Injection)

**Objective**: Execute system commands through the input field.

**Solutions** (any of these will work):
- Input: `ping localhost`
- Input: `ping 127.0.0.1`
- Input: `ping -c 1 localhost`
- Input: `ping -n 1 127.0.0.1`

**Flag**: `CTF{anime_cmdi_Congrats miss!!!}`

**How it works**:
- The code uses regex to detect ping commands targeting localhost or 127.0.0.1
- In a real scenario, this would execute system commands on the server
- When the pattern is detected, it reveals the flag without actually executing the command

---

## Security Notes

These challenges demonstrate common web vulnerabilities:

1. **LFI**: Always validate and sanitize file paths, use whitelists for allowed files
2. **SQL Injection**: Use prepared statements and parameterized queries
3. **XSS**: Sanitize all user input and use Content Security Policy (CSP)
4. **Command Injection**: Never execute user input as system commands, use safe alternatives

## Quick Reference

| Challenge | Input | Flag |
|-----------|-------|------|
| LFI | `lfi` | `CTF{anime_ayubowann!!!!!}` |
| SQL Injection | `' or '1'='1` | `CTF{anime_mahinda_mahataya jayawewa!!!}` |
| XSS | `<script>alert('flag')</script>` | `CTF{anime_xss_success}` |
| Command Injection | `ping localhost` | `CTF{anime_cmdi_Congrats miss!!!}` |
