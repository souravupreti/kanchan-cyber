# 🛡️ CyberGuard Portal - How to Run This Project

**This guide is for beginners. Follow the steps carefully.**

---

## **⚠️ Important: This Project Requires These 3 Things**

Before you can run this project, your computer needs:

1. **PHP** (Programming language) - NOT installed yet
2. **MySQL** (Database) - NOT installed yet  
3. **A Web Server** (Apache/IIS) - NOT installed yet

**Without these, the code cannot run.**

---

## **🚀 EASIEST WAY: Download & Install XAMPP**

XAMPP is ONE application that includes PHP + MySQL + Apache all together.

### **Step 1: Download XAMPP**
- Go to: https://www.apachefriends.org/download.html
- Click the green **Download** button (Windows version)
- File size: ~150MB
- **Wait for download to complete**

### **Step 2: Install XAMPP**
- Find downloaded file (usually in Downloads folder)
- **Double-click** it to start installation
- When asked "Where to install?" → **Keep default: C:\xampp**
- Click **Next** → **Install** → **Finish**
- **Installation takes 5-10 minutes**

### **Step 3: Copy Project Files**
- Open **File Explorer** (Windows key + E)
- Navigate to: `C:\xampp\htdocs`
- **Copy your `cybersecurity-portal` folder here**
- Path should be: `C:\xampp\htdocs\cybersecurity-portal`

### **Step 4: Start XAMPP Services**
- Find and **double-click**: `C:\xampp\xampp-control.exe`
- A control panel window opens
- Click **Start** button next to **Apache**
- Click **Start** button next to **MySQL**
- **Wait until both show GREEN status** ✓

### **Step 5: Create Database**
- Open browser (Chrome, Firefox, Edge, etc.)
- Go to: `http://localhost/phpmyadmin`
- You see a page with "phpMyAdmin" title
- Click **SQL** tab at the top
- Find file: `C:\Users\soura\Downloads\kanchan\cybersecurity-portal\database.sql`
- **Open it with Notepad**
- **Copy ALL text** (Ctrl+A → Ctrl+C)
- **Paste into phpMyAdmin** SQL box (Ctrl+V)
- Click **Go** button
- **Wait for success message**

### **Step 6: Run the Project**
- Open browser
- Go to: `http://localhost/cybersecurity-portal/`
- **You should see the dark-themed website!** 🎉

---

## **📋 Checklist - Did You Complete All Steps?**

- [ ] Downloaded XAMPP
- [ ] Installed XAMPP to C:\xampp
- [ ] Copied cybersecurity-portal to C:\xampp\htdocs
- [ ] Started Apache (green status)
- [ ] Started MySQL (green status)
- [ ] Imported database.sql in phpMyAdmin
- [ ] Opened http://localhost/cybersecurity-portal/

**If ALL checked → It works! ✓**

---

## **🧪 Test the Website**

Once running, click these links to test:

1. **Home** → Should see matrix animation
2. **Threats** → Should see threat list from database
3. **Tips** → Should see expandable tips
4. **Quiz** → Answer 5 questions
5. **Report** → Fill and submit form
6. **Contact** → Send message

---

## **❌ Troubleshooting**

### **Problem: "Cannot connect to database"**
**Solution:**
- Make sure MySQL is RUNNING (green in XAMPP)
- Check `config.php` file has correct database name: `cybersecurity_portal`

### **Problem: "Page not found" or "404 Error"**
**Solution:**
- Check project is in correct folder: `C:\xampp\htdocs\cybersecurity-portal`
- URL should be: `http://localhost/cybersecurity-portal/` (NOT other URLs)

### **Problem: "Apache won't start"**
**Solution:**
- Run XAMPP Control Panel **as Administrator** (right-click → Run as Admin)
- Port 80 might be in use by another program

### **Problem: phpMyAdmin is blank**
**Solution:**
- Wait 30 seconds
- Make sure BOTH Apache AND MySQL are running
- Try: `http://localhost/phpmyadmin/` (with slash at end)

### **Problem: "Access Denied" error in phpMyAdmin**
**Solution:**
- Username: `root`
- Password: (leave blank - empty)
- Click **Go**

### **Problem: Database import failed**
**Solution:**
- Go back to SQL tab
- Click **Clear** button
- Try pasting database.sql again
- Make sure you copied the ENTIRE file

---

## **📂 File Structure - Where Files Go**

```
C:\xampp\htdocs\cybersecurity-portal\    ← Your project folder
├── index.php                            ← Main page
├── threats.php
├── tips.php
├── quiz.php
├── report.php
├── contact.php
├── config.php                           ← Database connection
├── database.sql                         ← Database file
├── README.md
├── css/
│   └── style.css                        ← Styling
├── js/
│   ├── main.js
│   ├── matrix.js
│   └── quiz.js
└── images/
```

---

## **🔗 Important URLs**

| What | URL |
|------|-----|
| Website Home | http://localhost/cybersecurity-portal/ |
| phpMyAdmin | http://localhost/phpmyadmin |
| XAMPP Dashboard | http://localhost |
| Database Manager | http://localhost/phpmyadmin (user: root, pass: blank) |

---

## **🆘 Still Not Working?**

**Try this restart process:**

1. Open XAMPP Control Panel
2. Click **Stop** for both Apache and MySQL
3. **Wait 10 seconds**
4. Click **Start** for Apache
5. **Wait 5 seconds**
6. Click **Start** for MySQL
7. **Wait 5 seconds**
8. Try accessing: `http://localhost/cybersecurity-portal/`

---

## **⏹️ How to Stop the Website**

When you're done:

1. Open XAMPP Control Panel
2. Click **Stop** for Apache
3. Click **Stop** for MySQL
4. Close the Control Panel window

---

## **💡 Important Notes**

- **XAMPP must be running** to use the website (you see it in taskbar)
- **The website only works when Apache + MySQL are GREEN**
- **Turn off XAMPP** when you're done to save computer resources
- You can **restart** XAMPP anytime - nothing gets deleted

---

## **❓ Quick Questions**

**Q: Can I access this website from my phone?**  
A: Yes, if on same Wi-Fi. Use: `http://[YOUR_COMPUTER_IP]:80/cybersecurity-portal/`

**Q: Do I need internet to run this?**  
A: No, it's completely local (offline)

**Q: Can I share this with others?**  
A: Yes, tell them to install XAMPP, copy project, import database

**Q: Will it work after I restart my computer?**  
A: Yes, just start XAMPP again

**Q: How do I backup my data?**  
A: Backup the `cybersecurity-portal` folder and MySQL database

---

## **📞 If You Still Need Help**

1. **Check that all files exist**: `C:\xampp\htdocs\cybersecurity-portal\`
2. **Verify XAMPP status**: Both Apache & MySQL should be GREEN
3. **Test database**: Go to `http://localhost/phpmyadmin` 
4. **Check browser console**: Press F12 → Console tab → Look for red errors
5. **Restart everything**: Stop all services, wait, restart

---

## **✅ You're All Set!**

Once you complete these steps, your cybersecurity portal will be:
- ✓ Running locally on your computer
- ✓ Connected to MySQL database
- ✓ Showing all 6 pages with data
- ✓ Accepting form submissions
- ✓ Displaying threats, tips, and quiz

**Happy learning! 🎓**

---

**Created for College Project - CyberGuard Portal**  
**Last Updated: 2024**
