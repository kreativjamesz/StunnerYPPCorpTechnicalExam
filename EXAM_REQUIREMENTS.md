# Mini CMS: Song Lyrics - Exam Requirements

## ⏰ Time Limit
**Maximum 3 hours** to complete this exam.

## 📋 PRODUCT REQUIREMENTS

### 1. Create a new song entry
**Required fields:**
- ✅ Title
- ✅ Artist
- ✅ Lyrics

### 2. Edit an existing song entry
**Update:**
- ✅ Title
- ✅ Artist
- ✅ Lyrics

### 3. Delete a song entry
- ✅ Delete functionality

### 4. List all song entries
**Display:**
- ✅ Title
- ✅ Artist
- ✅ Date created

## 🛠️ TECHNICAL REQUIREMENTS

### Backend: Option A - PHP ✅
- ✅ Native PHP only (no frameworks)
- ✅ PHP 7+ or PHP 8+
- ✅ MySQL or MariaDB

### Database
- ✅ Must persist data in MySQL/MariaDB

## 📦 WHAT TO SUBMIT

### A. All source code ✅
- ✅ GitHub repository link

### B. README.md including:
- ✅ Setup instructions
- ✅ How to run locally
- ✅ Database setup steps (import / migrations)

### C. Database:
- ✅ .sql export file OR
- ✅ migrations + seed data

## 📝 NOTES
- ✅ May use pre-made frontend template or UI framework
- ✅ Main assessment: backend skills, structure, correctness
- ✅ Keep it simple and working
- ✅ Avoid over engineering

## ✅ ASSESSMENT CRITERIA

1. **Overall functionality (CRUD completeness)**
   - ✅ Create
   - ✅ Read (List + View)
   - ✅ Update (Edit)
   - ✅ Delete

2. **Code cleanliness & organization**
   - ✅ MVC structure
   - ✅ Clean code

3. **Proper database usage**
   - ✅ PDO with prepared statements
   - ✅ Migrations
   - ✅ Seeders

4. **Ability to follow instructions**
   - ✅ All requirements met

5. **Basic security practices**
   - ✅ Input validation
   - ✅ Safe queries (prepared statements)
   - ✅ XSS protection (htmlspecialchars)

## 🎯 Current Status

### ✅ Completed:
- [x] Database setup (musics table)
- [x] Migration system
- [x] Seeder with sample data
- [x] List view (shows Title, Artist, Date created)
- [x] View single song
- [x] Admin layout
- [x] MVC structure

### ⏳ To Do:
- [ ] CREATE form (add new song)
- [ ] CREATE controller action
- [ ] EDIT form (update song)
- [ ] EDIT controller action
- [ ] DELETE functionality
- [ ] Input validation
- [ ] Success/error messages
- [ ] Final testing

## 📌 Important Notes
- Focus on: **Title, Artist, Lyrics** (required fields)
- Optional fields (album, genre, status) can stay but not required
- Keep it simple and functional
