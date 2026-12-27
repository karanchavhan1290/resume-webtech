<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VTU Student Course &amp; Academic Registration</title>
    <link rel="stylesheet" href="style.css">

    <!-- jQuery Library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>

    <header class="page-header">
        <div class="header-wrap">
            <span class="badge">VTU Web Technology &bull; Assignment 2</span>
            <h1>Student Academic Registration Portal</h1>
            <p>Department of Computer Science &amp; Engineering &bull; Academic Year 2026–27</p>
        </div>
    </header>

    <main class="container">
        <div class="form-intro">
            <h2>Registration Form</h2>
            <p>Please fill in your personal, academic, and contact details below. Fields marked with <span class="req">*</span> are mandatory.</p>
        </div>

        <form action="process.php" method="POST" id="regForm" novalidate>

            <!-- Section 1: Personal Details -->
            <fieldset class="form-section">
                <legend>1. Personal Information</legend>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Student Full Name <span class="req">*</span></label>
                        <input type="text" name="name" id="name" placeholder="e.g., Karan B Chavhan" required>
                        <small class="error-msg" id="err-name"></small>
                    </div>

                    <div class="form-group">
                        <label for="usn">University Seat Number (USN) <span class="req">*</span></label>
                        <input type="text" name="usn" id="usn" maxlength="12" placeholder="e.g., 2JH24CS058" required>
                        <small class="error-msg" id="err-usn"></small>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth <span class="req">*</span></label>
                        <input type="date" name="dob" id="dob" required>
                        <small class="error-msg" id="err-dob"></small>
                    </div>

                    <div class="form-group">
                        <label>Gender <span class="req">*</span></label>
                        <div class="radio-row">
                            <label class="inline-option">
                                <input type="radio" name="gender" value="Male" required> Male
                            </label>
                            <label class="inline-option">
                                <input type="radio" name="gender" value="Female"> Female
                            </label>
                            <label class="inline-option">
                                <input type="radio" name="gender" value="Other"> Other
                            </label>
                        </div>
                        <small class="error-msg" id="err-gender"></small>
                    </div>
                </div>
            </fieldset>

            <!-- Section 2: Academic Details -->
            <fieldset class="form-section">
                <legend>2. Academic Details</legend>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="course">Branch / Course <span class="req">*</span></label>
                        <select name="course" id="course" required>
                            <option value="">-- Select Course --</option>
                            <option value="CSE">CSE (Computer Science &amp; Engineering)</option>
                            <option value="AIML">AIML (Artificial Intelligence &amp; ML)</option>
                            <option value="ISE">ISE (Information Science &amp; Engineering)</option>
                            <option value="ECE">ECE (Electronics &amp; Communication)</option>
                            <option value="EEE">EEE (Electrical &amp; Electronics)</option>
                            <option value="MECH">MECH (Mechanical Engineering)</option>
                        </select>
                        <small class="error-msg" id="err-course"></small>
                    </div>

                    <div class="form-group">
                        <label for="semester">Current Semester <span class="req">*</span></label>
                        <select name="semester" id="semester" required>
                            <option value="">-- Select Semester --</option>
                            <option value="1st">1st Semester</option>
                            <option value="2nd">2nd Semester</option>
                            <option value="3rd">3rd Semester</option>
                            <option value="4th">4th Semester</option>
                            <option value="5th">5th Semester</option>
                            <option value="6th">6th Semester</option>
                            <option value="7th">7th Semester</option>
                            <option value="8th">8th Semester</option>
                        </select>
                        <small class="error-msg" id="err-semester"></small>
                    </div>

                    <div class="form-group full-width">
                        <label>Elective / Lab Track Preferences (Optional)</label>
                        <div class="checkbox-row">
                            <label class="inline-option">
                                <input type="checkbox" name="tracks[]" value="Web Technology"> Web Technology
                            </label>
                            <label class="inline-option">
                                <input type="checkbox" name="tracks[]" value="Database Management"> Database Management
                            </label>
                            <label class="inline-option">
                                <input type="checkbox" name="tracks[]" value="Computer Networks"> Computer Networks
                            </label>
                            <label class="inline-option">
                                <input type="checkbox" name="tracks[]" value="Data Science & Python"> Data Science &amp; Python
                            </label>
                        </div>
                    </div>
                </div>
            </fieldset>

            <!-- Section 3: Contact & Address -->
            <fieldset class="form-section">
                <legend>3. Contact Information</legend>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input type="email" name="email" id="email" placeholder="e.g., student@gmail.com" required>
                        <small class="error-msg" id="err-email"></small>
                    </div>

                    <div class="form-group">
                        <label for="mobile">Mobile Number (10 Digits) <span class="req">*</span></label>
                        <input type="tel" name="mobile" id="mobile" pattern="[0-9]{10}" maxlength="10" placeholder="e.g., 9876543210" required>
                        <small class="error-msg" id="err-mobile"></small>
                    </div>

                    <div class="form-group full-width">
                        <label for="address">Permanent Address <span class="req">*</span></label>
                        <textarea name="address" id="address" rows="3" maxlength="200" placeholder="House No., Street, City, State, PIN" required></textarea>
                        <div class="field-meta">
                            <small class="error-msg" id="err-address"></small>
                            <small class="char-count" id="charCount">0 / 200</small>
                        </div>
                    </div>
                </div>
            </fieldset>

            <div class="buttons">
                <button type="submit" class="btn-submit">Submit Registration</button>
                <button type="reset" class="btn-reset" id="resetBtn">Clear Form</button>
            </div>

        </form>
    </main>

    <footer class="page-footer">
        <p>&copy; 2026 Student Academic Portal &bull; Developed by Karan Chavhan (5th Sem CSE)</p>
    </footer>

</body>
</html>
