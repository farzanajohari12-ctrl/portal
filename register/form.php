<?php
session_start();
require_once "../database/db.php";

/*
|--------------------------------------------------------------------------
| Get Registration ID from URL
|--------------------------------------------------------------------------
| URL example:
| /portal.intralogyc/register/form/25
*/

// get id from rewrite rule OR query string
$register_id = $_GET['user'] ?? null;

if (!$register_id) {
    die("Invalid registration session.");
}


/*
|--------------------------------------------------------------------------
| Validate registration record
|--------------------------------------------------------------------------
*/

$stmt = mysqli_prepare($link,
    "SELECT user_id, company_id, status_reg, date_register
     FROM register
     WHERE user_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $register_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$register = mysqli_fetch_assoc($result);

if (!$register) {
    die("Registration not found.");
}


/*
|--------------------------------------------------------------------------
| OPTIONAL SECURITY CHECK (Recommended)
|--------------------------------------------------------------------------
| Block expired registration (>24 hours)
*/

if ($register['status_reg'] != '1') {
    die("Registration already completed or invalid.");
}

if (strtotime($register['date_register']) < strtotime('-24 hours')) {
    die("Registration session expired.");
}


/*
|--------------------------------------------------------------------------
| Ready to use
|--------------------------------------------------------------------------
*/

$user_id = $register['user_id'];
$company_id = $register['company_id'];

$sql_company = "SELECT c_name FROM company WHERE c_id = ? LIMIT 1";

if ($stmt_comp = mysqli_prepare($link, $sql_company)) {
    mysqli_stmt_bind_param($stmt_comp, "i", $company_id);
    mysqli_stmt_execute($stmt_comp);
    mysqli_stmt_bind_result($stmt_comp, $fetched_name);
    
    if (mysqli_stmt_fetch($stmt_comp)) {
        $company_name = $fetched_name;
    }
    mysqli_stmt_close($stmt_comp);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Onboarding Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="/portal.intralogyc/uploads/img/favicon/favicon.png">
    <style>
        :root {
            --brand-deep: #0b1f48;
            --brand-light: #1e3a8a;
            --success: #10b981;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --soft-bg: #f8fafc;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--brand-deep) 0%, var(--brand-light) 100%);
            background-attachment: fixed;
            color: var(--text-main);
            margin: 0;
            display: flex;
            align-items: center; 
            justify-content: center;
            min-height: 100vh;
            padding: 15px;
        }

        label span.required {
            color: #ef4444; /* Warna merah */
            margin-left: 4px;
            font-size: 14px;
        }

        .app-container {
            width: 100%;
            max-width: 1100px;
            background: var(--bg-card);
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Top Nav */
        .header-nav {
            display: flex;
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 0 10px;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .header-nav::-webkit-scrollbar { display: none; }

        .p-tab {
            padding: 16px 20px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            border-bottom: 3px solid transparent;
            transition: 0.2s;
            white-space: nowrap;
        }

        .p-tab.active { color: var(--brand-deep); border-bottom-color: var(--brand-deep); }

        /* Layout Grid */
        .form-body {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 600px;
        }

        /* Sidebar */
        .sidebar {
            background: var(--soft-bg);
            border-right: 1px solid var(--border);
            padding: 25px 15px;
        }

        .sidebar-title {
            font-size: 10px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 12px;
            font-weight: 700;
            letter-spacing: 0.05em;
        }

        .s-tab {
            display: block;
            padding: 10px 12px;
            margin-bottom: 4px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
            transition: 0.2s;
        }

        .s-tab.active { background: var(--brand-deep); color: white; }

        /* Content Area */
        .main-content { padding: 35px; background: white; }
        .main-section, .sub-section { display: none; }
        .active { display: block; }

        h2 { margin: 0 0 5px 0; font-size: 24px; font-weight: 700; color: var(--brand-deep); }
        p.desc { color: var(--text-muted); font-size: 14px; margin-bottom: 30px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .field { margin-bottom: 15px; }
        .full { grid-column: span 2; }

        label { display: block; font-size: 11px; font-weight: 700; margin-bottom: 5px; color: #475569; text-transform: uppercase; }
        
        input, select, textarea {
            width: 100%;
            padding: 11px 15px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            background: #fdfdfd;
        }

        input:focus { outline: none; border-color: var(--brand-deep); background: #fff; }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn { padding: 12px 28px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: 0.2s; }
        .btn:hover { opacity: 0.9; }
        .btn-primary { background: var(--brand-deep); color: white; }
        .btn-ghost { background: #f1f5f9; color: var(--text-muted); }
        .btn-success { background: var(--success); color: white; }

        /* Mobile */
        @media (max-width: 768px) {
            .form-body { grid-template-columns: 1fr !important; }
            .sidebar { display: flex; overflow-x: auto; border-right: none; border-bottom: 1px solid var(--border); gap: 8px; padding: 10px; }
            .sidebar-title { display: none; }
            .s-tab { margin-bottom: 0; white-space: nowrap; }
            .footer { flex-direction: column; }
            .btn { width: 100%; }
        }

        /* The Modal Background */
        #handbook-section {
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            background-color: rgba(0,0,0,0.6); /* Black background with opacity */
            backdrop-filter: blur(5px);
        }

        /* The Modal Box Content */
        #handbook-section .modal-content {
            background-color: #fff;
            margin: 5% auto; 
            padding: 25px;
            border-radius: 15px;
            width: 80%; 
            max-width: 900px;
            height: 80vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .s-tab.completed::after{
            content:" ✔";
            color:#28a745;
            font-weight:bold;
        }

        .s-tab.locked{
            opacity:.5;
            pointer-events:none;
        }

        textarea, input, select, button {
            font-family: inherit;
        }
    </style>
</head>
<body>

<div class="app-container">
    <div class="header-nav" id="mainTabs">
        <div class="p-tab active" data-target="personal">Personal Particular Form</div>
        <div class="p-tab" data-target="ptb">PTB Form</div>
        <div class="p-tab" data-target="asset-sign">Asset Sign Off Form</div>
        <div class="p-tab" data-target="asset-agree">Asset Sign Off Agreement</div>
    </div>

    <div class="form-body">
        <div class="sidebar" id="personalSidebar">
            <div class="sidebar-title">General Details</div>
            <div class="s-tab active" data-sub="detail">Personal Details</div>
            <div class="s-tab" data-sub="dependant">Dependant</div>
            <div class="s-tab" data-sub="edu">Education</div>
            <div class="s-tab" data-sub="emergency">Emergency Contact</div>
            <div class="s-tab" data-sub="bank">Bank Details</div>
            <div class="s-tab" data-sub="epf">EPF Funds Details</div>
            <div class="s-tab" data-sub="socso">SOCSO Details</div>
            <div class="s-tab" data-sub="tax">Income Tax Details</div>
        </div>

        <form class="main-content" id="masterForm" enctype="multipart/form-data">
            <input type="hidden" name="user" value="<?php echo $user_id; ?>">

            <div id="personal" class="main-section active">
                <!-- 1. Personal Details -->
                <div id="detail" class="sub-section active">
                    <h2>Personal Details</h2>
                    <p class="desc">Please ensure all fields match your legal ID.</p>
                    <div class="form-grid">
                        <div class="field full">
                            <label>Staff ID <span class="required">*</span></label>
                            <input type="text" id="staff_id" name="staff_id" placeholder="e.g. ABC001" required class="req" data-upper>
                        </div>

                        <div class="field">
                            <label>First Name <span class="required">*</span></label>
                            <input type="text" id="first_name" name="first_name" required class="req char-only" placeholder="e.g. Jane" data-cap>
                        </div>

                        <div class="field">
                            <label>Last Name <span class="required">*</span></label>
                            <input type="text" id="last_name" name="last_name" required class="req char-only" placeholder="Doe" data-cap>
                        </div>

                        <div class="field full">
                            <label>Identification Type <span class="required">*</span></label>

                            <select id="id_type" name="id_type" class="form-input req" required>
                                <option value="" disabled selected>Select Type</option>
                                <option value="ic">IC (MyKad)</option>
                                <option value="passport">Passport</option>
                            </select>
                        </div>

                        <div class="field full">
                            <label>IC / Passport No. <span class="required">*</span></label>

                            <input type="text"
                                id="id_number"
                                name="id_number"
                                placeholder="Select type first"
                                autocomplete="off"
                                class="form-input req" required>
                        </div>

                        <div class="field full">
                            <label>Permanent Address <span class="required">*</span></label>
                            <textarea 
                                id="address" 
                                name="address" 
                                rows="3" 
                                placeholder="No. 12, Street Name..."
                                class="req"
                                required data-cap></textarea>
                        </div>

                        <div class="field">
                            <label>Home No.</label>
                            <input type="tel" id="home_no" name="home_no" class="phone-val" placeholder="0312345678">
                        </div>
                        <div class="field">
                            <label>HP Number <span class="required">*</span></label>
                            <input type="tel" id="hp_no" name="hp_no" class="req phone-val" required placeholder="+60123456789">
                        </div>

                        <div class="field full">
                            <label>Email (Personal) <span class="required">*</span></label>
                            <input type="email" id="email_personal" name="email_personal" placeholder="john.doe@gmail.com" class="req" required>
                        </div>

                        <div class="field full">
                            <label>Email (Company) <span class="required">*</span></label>
                            <input type="email" id="email_company" name="email_company" placeholder="john.doe@company.com" class="req" required>
                        </div>

                        <div class="field">
                            <label>Gender <span class="required">*</span></label>
                            <select id="gender" name="gender" class="req" required>
                                <option value="" disabled selected>Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Date of Birth <span class="required">*</span></label>
                            <input type="date" id="dob" name="dob" onchange="calculateAge()" class="req" required>
                        </div>

                        <div class="field">
                            <label>Age <span class="required">*</span></label>
                            <input type="number" id="age" name="age" placeholder="25" readonly>
                        </div>
                        <div class="field">
                            <label>Nationality <span class="required">*</span></label>
                            <select id="nationality" name="nationality" class="req" required>
                                <option value="">Select Nationality</option>
                                <?php include 'get_nationalities.php'; ?>
                            </select>
                        </div>

                        <div class="field full">
                            <label>Place of Birth <span class="required">*</span></label>
                            <input type="text" 
                                id="pob" 
                                name="pob" 
                                placeholder="Enter place of birth"
                                data-cap class="req" required>
                        </div>

                        <div class="field">
                            <label>Race <span class="required">*</span></label>
                            <select id="race" name="race" class="toggle-other req" required data-target="other-race">
                                <option value="" disabled selected>Select Race</option>
                                <option value="Malay">Malay</option>
                                <option value="Chinese">Chinese</option>
                                <option value="Indian">Indian</option>
                                <option value="others">Others</option>
                            </select>
                            <input type="text"
                            id="other-race"
                            name="other_race"
                            placeholder="Please specify race" style="display: none; margin-top: 8px;" data-cap>
                        </div>

                        <div class="field">
                            <label>Religion <span class="required">*</span></label>
                            <select id="religion" name="religion" class="toggle-other req" required data-target="other-religion">
                                <option value="" disabled selected>Select Religion</option>
                                <option value="islam">Islam</option>
                                <option value="buddhist">Buddhist</option>
                                <option value="christian">Christian</option>
                                <option value="hindu">Hindu</option>
                                <option value="others">Others</option>
                            </select>
                            <input type="text" id="other-religion" name="other_religion" placeholder="Please specify religion" style="display: none; margin-top: 8px;" data-cap>
                        </div>

                        <div class="field full">
                            <label>Marital Status <span class="required">*</span></label>
                            <select id="marital_status" name="marital_status" class="req" required>
                                <option value="" disabled selected>Select Status</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                                <option value="Widowed">Widowed</option>
                            </select>
                        </div>

                        <div class="field">
                            <label>Vehicle No.</label>
                            <input type="text" id="vehicle_no" name="vehicle_no" placeholder="e.g. WXX 1234" data-upper>
                        </div>

                        <div class="field">
                            <label>Vehicle Type</label>
                            <select id="vehicle_type" name="vehicle_type" class="toggle-other" data-target="other-vehicle-input">
                                <option value="">Select Vehicle Type</option>
                                <option value="Car">Car</option>
                                <option value="Motorcycle">Motorcycle</option>
                                <option value="others">Others</option> 
                            </select>
                            <input type="text" id="other-vehicle-input" name="other_vehicle_type" placeholder="Please specify" style="display: none; margin-top: 10px;" data-cap>
                        </div>

                        <div class="field full">
                            <label for="home_work_distance">Home-Work Distance (km) <span class="required">*</span></label>
                            <input type="number" id="home_work_distance" name="home_work_distance" step="0.1" placeholder="e.g. 15.5" class="req" required>
                        </div>
                    </div>

                    <div class="footer">
                        <button class="btn btn-primary btn-next"
                            onclick="nextSection()">
                            Next
                        </button>
                    </div>
                </div>

                <!-- 2. Dependant Details -->
                <div id="dependant" class="sub-section">
                    <h2>Dependant Details</h2>
                    <p class="desc">List your immediate dependants (Spouse/Children), if any. Leave blank if not applicable.</p>
                    <div class="form-grid">
                        <div class="field full">
                            <label>Spouse Name</label>
                            <input type="text" 
                                id="spouse_name" 
                                name="spouse_name" 
                                placeholder="e.g. Jane Doe"
                                data-cap class="char-only">
                        </div>

                        <div class="field full">
                            <label>Identification Type</label>

                            <select id="spouse_id_type" name="spouse_id_type" class="form-input">
                                <option value="" disabled selected>Select Type</option>
                                <option value="ic">IC (MyKad)</option>
                                <option value="passport">Passport</option>
                            </select>
                        </div>

                        <div class="field full">
                            <label>Spouse Identification No.</label>

                            <input type="text"
                                id="spouse_ic"
                                name="spouse_ic"
                                placeholder="Select type first"
                                autocomplete="off"
                                class="form-input">
                        </div>

                        <div class="field full">
                            <label>Number Of Children</label>
                            <input type="number" 
                                id="num_children" 
                                name="num_children" 
                                placeholder="0" 
                                min="0">
                        </div>
                    </div>

                    <div class="footer">
                        <button class="btn btn-ghost" onclick="prevSection()">Back</button>

                        <button class="btn btn-primary btn-next"
                            onclick="nextSection()">
                            Next
                        </button>
                    </div>
                </div>

                <!-- 3. Education History -->
                <div id="edu" class="sub-section">
                    <h2>Education History</h2>
                    <p class="desc">Details of your highest academic achievements.</p>
                    <div class="form-grid">
                        
                        <!-- Certificate Level -->
                        <div class="field full">
                            <label>Certificate Level <span class="required">*</span></label>
                            <select id="edu_level" name="edu_level" class="req" required>
                                <option value="" disabled selected>Select Level</option>
                                <option value="SPM">SPM / O-Level</option>
                                <option value="STPM">STPM / A-Level / Matriculation</option>
                                <option value="Diploma">Diploma</option>
                                <option value="Bachelor">Bachelor's Degree</option>
                                <option value="Master">Master's Degree</option>
                                <option value="PHD">PhD</option>
                                <option value="Others">Professional Certificate / Others</option>
                            </select>
                        </div>

                        <!-- Field of Study -->
                        <div class="field full">
                            <label>Field Of Study <span class="required">*</span></label>
                            <input type="text" 
                                id="edu_field" 
                                name="edu_field" 
                                placeholder="e.g. Computer Science / Business Administration"
                                data-cap class="req" required>
                        </div>

                        <!-- School / College -->
                        <div class="field full">
                            <label>School / College / University <span class="required">*</span></label>
                            <input type="text" 
                                id="edu_school" 
                                name="edu_school" 
                                placeholder="e.g. Universiti Malaya"
                                data-cap class="req" required>
                        </div>

                        <div class="field full">
                            <label>Upload Education Certificates</label>
                            <!-- Note the [] in the name and the 'multiple' attribute -->
                            <input type="file" 
                                id="edu_cert_file" 
                                name="edu_cert_file[]" 
                                accept=".pdf,.jpg,.jpeg,.png" 
                                multiple>
                            <small style="color: #666; font-size: 11px;">You can select multiple files. PDF, JPG, PNG (Max: 2MB each)</small>
                        </div>

                    </div>

                    <div class="footer">
                        <button class="btn btn-ghost" onclick="prevSection()">Back</button>

                        <button class="btn btn-primary btn-next"
                            onclick="nextSection()">
                            Next
                        </button>
                    </div>
                </div>

                <!-- 4. Emergency Contact -->
                <div id="emergency" class="sub-section">
                    <h2>Emergency Contact</h2>
                    <p class="desc">Who should we contact in case of an emergency?</p>
                    <div class="form-grid">
                        <!-- Contact Name -->
                        <div class="field full">
                            <label>Contact Name <span class="required">*</span></label>
                            <input type="text" 
                                id="emergency_name" 
                                name="emergency_name" 
                                placeholder="e.g. Ahmad Bin Ali"
                               data-cap class="req char-only" required>
                        </div>

                        <!-- Contact Number -->
                        <div class="field">
                            <label>Contact Number <span class="required">*</span></label>
                            <input type="tel" 
                                id="emergency_phone" 
                                name="emergency_phone" 
                                placeholder="e.g. +60123456789" class="req phone-val" required>
                        </div>

                        <!-- Relationship (Using your .toggle-other script) -->
                        <div class="field">
                            <label>Relationship <span class="required">*</span></label>
                            <select id="emergency_relation_select" 
                                    name="emergency_relation_select" 
                                    class="toggle-other req" 
                                    data-target="other-emergency-relation" required>
                                <option value="" disabled selected>Select Relationship</option>
                                <option value="Spouse">Spouse</option>
                                <option value="Parent">Parent</option>
                                <option value="Sibling">Sibling</option>
                                <option value="Child">Child</option>
                                <option value="others">Others</option>
                            </select>
                            
                            <input type="text" 
                                id="other-emergency-relation" 
                                name="other_emergency_relation" 
                                placeholder="Please specify relationship" 
                                data-cap style="display:none; margin-top:8px;">
                        </div>
                    </div>

                    <div class="footer">
                        <button class="btn btn-ghost" onclick="prevSection()">Back</button>

                        <button class="btn btn-primary btn-next"
                            onclick="nextSection()">
                            Next
                        </button>
                    </div>
                </div>

                <!-- 5. Bank Details -->
                <div id="bank" class="sub-section">
                    <h2>Bank Details</h2>
                    <p class="desc">Required for payroll processing. Please ensure the account is active.</p>
                    <div class="form-grid">
                        <!-- Account Holder Name -->
                        <div class="field full">
                            <label>Account Holder Name <span class="required">*</span></label>
                            <input type="text" 
                                id="bank_holder_name" 
                                name="bank_holder_name" 
                                placeholder="e.g. John Doe"
                                data-cap class="req char-only" required>
                        </div>

                        <!-- Bank Name (Dropdown) -->
                        <div class="field">
                            <label>Bank Name <span class="required">*</span></label>
                            <select id="bank_name" name="bank_name" class="toggle-other req" data-target="other-bank" required>
                                <option value="" disabled selected>Select Bank</option>
                                <option value="Maybank">Maybank</option>
                                <option value="CIMB Bank">CIMB Bank</option>
                                <option value="Public Bank">Public Bank</option>
                                <option value="RHB Bank">RHB Bank</option>
                                <option value="Hong Leong Bank">Hong Leong Bank</option>
                                <option value="AmBank">AmBank</option>
                                <option value="others">Others</option>
                            </select>
                            
                            <!-- Other Bank Input (Title Case) -->
                            <input type="text" 
                                id="other-bank" 
                                name="other_bank" 
                                placeholder="Please specify bank name" 
                                data-cap style="display:none; margin-top:8px;">
                        </div>

                        <!-- Account Number -->
                        <div class="field">
                            <label>Account Number <span class="required">*</span></label>
                            <input type="text" 
                                id="bank_acc_no" 
                                name="bank_acc_no" 
                                placeholder="e.g. 164212345678"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="req" required>
                        </div>
                    </div>

                    <div class="footer">
                        <button class="btn btn-ghost" onclick="prevSection()">Back</button>

                        <button class="btn btn-primary btn-next"
                            onclick="nextSection()">
                            Next
                        </button>
                    </div>
                </div>
                
                <!-- 6. EPF Details -->
                <div id="epf" class="sub-section">
                    <h2>EPF Funds Details</h2>
                    <p class="desc">Provide your EPF contribution details (KWSP).</p>
                    <div class="form-grid">
                        <!-- Account Name -->
                        <div class="field full">
                            <label>Account Name</label>
                            <input type="text" 
                                id="epf_account_name" 
                                name="epf_account_name" 
                                placeholder="e.g. John Doe"
                                data-cap class="char-only">
                        </div>

                        <!-- Member Number -->
                        <div class="field full">
                            <label>Member Number</label>
                            <input type="text" 
                                id="epf_member_no" 
                                name="epf_member_no" 
                                placeholder="e.g. 123456789" 
                                oninput="this.value = this.value.replace(/[^0-9-]/g, '')">
                        </div>
                    </div>

                    <div class="footer">
                        <button class="btn btn-ghost" onclick="prevSection()">Back</button>

                        <button class="btn btn-primary btn-next"
                            onclick="nextSection()">
                            Next
                        </button>
                    </div>
                </div>

                <!-- 7. SOCSO Details -->
                <div id="socso" class="sub-section">
                    <h2>SOCSO Details</h2>
                    <p class="desc">Social Security details for insurance purposes (PERKESO).</p>
                    <div class="form-grid">
                        <!-- Account Name -->
                        <div class="field full">
                            <label>Account Name </label>
                            <input type="text" 
                                id="socso_account_name" 
                                name="socso_account_name" 
                                placeholder="e.g. John Doe"
                                data-cap class="char-only">
                        </div>

                        <!-- Member Number (SOCSO No) -->
                        <div class="field full">
                            <label>Member Number</label>
                            <input type="text" 
                                id="socso_member_no" 
                                name="socso_member_no" 
                                placeholder="e.g. 85010114XXXX" 
                                oninput="this.value = this.value.replace(/[^0-9-]/g, '')">
                        </div>
                    </div>

                    <div class="footer">
                        <button class="btn btn-ghost" onclick="prevSection()">Back</button>

                        <button class="btn btn-primary btn-next"
                            onclick="nextSection()">
                            Next
                        </button>
                    </div>
                </div>

                <!-- 8. Income Tax Details -->
                <div id="tax" class="sub-section">
                    <h2>Income Tax Details</h2>
                    <p class="desc">Tax Identification information (LHDN).</p>
                    <div class="form-grid">
                        <!-- Account Name -->
                        <div class="field full">
                            <label>Account Name</label>
                            <input type="text" 
                                id="tax_account_name" 
                                name="tax_account_name" 
                                placeholder="e.g. John Doe"
                                data-cap class="char-only">
                        </div>

                        <!-- Tax File Number -->
                        <div class="field full">
                            <label>Tax File Number </label>
                            <input type="text" 
                                id="tax_file_no" 
                                name="tax_file_no" 
                                placeholder="e.g. SG 12345678901"
                                oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9- ]/g, '')">
                        </div>
                    </div>

                    <div class="footer">
                        <button class="btn btn-ghost" onclick="prevSection()">Back</button>

                        <button class="btn btn-primary"
                            onclick="nextSection()">
                            Continue to PTB
                        </button>
                    </div>
                </div>

            </div>

            <div id="ptb" class="main-section">
                <h2>PTB Form</h2>
                <p class="desc">Please provide your gross taxable salary and contribution details for the current year.</p>

                <div class="form-grid">
                    <!-- Year -->
                    <div class="field full">
                        <label>Year</label>
                        <input type="number" id="ptb_year" name="ptb_year" min="2000" placeholder="e.g. 2022">
                    </div>

                    <!-- Employee Name -->
                    <div class="field full">
                        <label>Employee Name</label>
                        <input type="text" 
                            id="ptb_employee_name" 
                            name="ptb_employee_name" 
                            placeholder="Enter full name"
                            data-cap readonly style="background: #f1f3f5;">
                    </div>

                    <!-- EPF Number -->
                    <div class="field full">
                        <label>EPF Number</label>
                        <input type="text" id="ptb_epf_no" name="ptb_epf_no" placeholder="e.g. 12345678" readonly style="background: #f1f3f5;">
                    </div>

                    <div class="field full" style="margin-top: 20px;">
                        <h3 style="text-decoration: underline; font-size: 1rem;">From Jan till the last drawn salary</h3>
                    </div>

                    <!-- Total Gross Salary -->
                    <div class="field full">
                        <label>Total gross taxable salary/remuneration received:</label>
                        <input type="number" step="0.01" id="ptb_gross_salary" name="ptb_gross_salary" placeholder="0.00">
                    </div>

                    <!-- Total EPF Contributed -->
                    <div class="field full">
                        <label>Total EPF (Employee's portion) Contributed:</label>
                        <input type="number" step="0.01" id="ptb_total_epf" name="ptb_total_epf" placeholder="0.00">
                    </div>

                    <!-- Total PCB Deducted -->
                    <div class="field full">
                        <label>Total PCB deducted:</label>
                        <input type="number" step="0.01" id="ptb_total_pcb" name="ptb_total_pcb" placeholder="0.00">
                    </div>

                    <!-- Total Zakat Paid -->
                    <div class="field full">
                        <label>Total Zakat Paid (if any):</label>
                        <input type="number" step="0.01" id="ptb_total_zakat" name="ptb_total_zakat" placeholder="0.00">
                    </div>
                </div>

                <div class="footer">
                    <button type="button" class="btn btn-ghost" onclick="switchMain('personal')">Back</button>
                    <button type="button" onclick="completePTB()" class="btn btn-primary btn-next">
                        Next
                    </button>
                </div>
            </div>

            <div id="asset-sign" class="main-section">
                <h2>Asset Sign Off Form</h2>
                <p class="desc">Review the list of hardware and equipment issued to you.</p>

                <div class="form-grid">
                    <!-- Date Header -->
                    <div class="field full">
                        <label>Date <span class="required">*</span></label>
                        <input type="date" id="asset_date" name="asset_date" required class="req">
                    </div>

                    <!-- Section: General Details -->
                    <div class="field full" style="margin-top: 20px;">
                        <h3 style="border-bottom: 2px solid var(--border); padding-bottom: 5px; font-size: 14px; letter-spacing: 1px;">GENERAL DETAILS</h3>
                    </div>

                    <div class="field full">
                        <label>Name</label>
                        <input type="text" id="asset_employee_name" name="asset_employee_name" readonly style="background: #f1f3f5;" data-cap>
                    </div>

                    <div class="field">
                        <label>Staff ID</label>
                        <input type="text" id="asset_staff_id" name="asset_staff_id" readonly style="background: #f1f3f5;" data-upper>
                    </div>

                    <div class="field">
                        <label>IC Number</label>
                        <input type="text" id="asset_ic" name="asset_ic" readonly style="background: #f1f3f5;">
                    </div>

                    <div class="field">
                        <label>Contact Number</label>
                        <input type="text" id="asset_contact" name="asset_contact" readonly style="background: #f1f3f5;">
                    </div>

                    <div class="field">
                        <label>Email</label>
                        <input type="email" id="asset_email" name="asset_email" readonly style="background: #f1f3f5;">
                    </div>

                    <div class="field">
                        <label>Designation <span class="required">*</span></label>
                        <input type="text" id="asset_designation" name="asset_designation" placeholder="e.g. Software Engineer" data-cap class="req" required>
                    </div>

                    <div class="field">
                        <label>Department <span class="required">*</span></label>
                        <input type="text" id="asset_department" name="asset_department" placeholder="e.g. IT Department" data-cap class="req" required>
                    </div>

                    <!-- Section: Assets Details -->
                    <div class="field full" style="margin-top: 30px;">
                        <h3 style="border-bottom: 2px solid var(--border); padding-bottom: 5px; font-size: 14px; letter-spacing: 1px;">ASSETS DETAILS</h3>
                    </div>

                    <div class="field">
                        <label>Asset Name <span class="required">*</span></label>
                        <input type="text" id="asset_name_item" name="asset_name_item" placeholder="e.g. Laptop" data-cap class="req" required>
                    </div>

                    <div class="field">
                        <label>Asset No.# <span class="required">*</span></label>
                        <input type="text" id="asset_no" name="asset_no" placeholder="e.g. ASSET-001" data-upper class="req" required>
                    </div>

                    <div class="field">
                        <label>Model <span class="required">*</span></label>
                        <input type="text" id="asset_model" name="asset_model" placeholder="e.g. MacBook Pro M3" data-cap class="req" required>
                    </div>

                    <div class="field">
                        <label>Serial No.# <span class="required">*</span></label>
                        <input type="text" id="asset_serial" name="asset_serial" placeholder="e.g. C02X12345678" data-upper class="req" required>
                    </div>

                    <!-- Sambungan Assets Details -->
                    <div class="field">
                        <label>Brand <span class="required">*</span></label>
                        <input type="text" id="asset_brand" name="asset_brand" placeholder="e.g. Apple / Dell" data-cap class="req" required>
                    </div>

                    <div class="field">
                        <label>Processor <span class="required">*</span></label>
                        <input type="text" id="asset_processor" name="asset_processor" placeholder="e.g. M3 Pro / Intel i7" data-cap class="req" required>
                    </div>

                    <div class="field">
                        <label>OS <span class="required">*</span></label>
                        <select id="asset_os" name="asset_os" class="req" required>
                            <option value="" disabled selected>Select OS</option>
                            <option value="Windows 10">Windows 10</option>
                            <option value="Windows 10 Pro">Windows 10 Pro</option>
                            <option value="Windows 11">Windows 11</option>
                            <option value="Mac OS">Mac OS</option>
                            <option value="Linux">Linux</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>HDD Space (GB) <span class="required">*</span></label>
                        <input type="text" id="asset_hdd" name="asset_hdd" placeholder="e.g. 512" class="req" required>
                    </div>

                    <div class="field">
                        <label>Memory (GB) <span class="required">*</span></label>
                        <input type="text" id="asset_ram" name="asset_ram" placeholder="e.g. 16" class="req" required>
                    </div>

                    <div class="field">
                        <label>Software's <span class="required">*</span></label>
                        <input type="text" id="asset_software" name="asset_software" placeholder="e.g. Office 365, Adobe CC" data-cap class="req" required>
                    </div>

                    <div class="field full">
                        <label>Tools & Utilities <span class="required">*</span></label>
                        <input type="text" id="asset_tools" name="asset_tools" placeholder="e.g. Chrome, Slack" data-cap class="req" required>
                    </div>

                    <!-- Checkbox Section -->
                    <div class="field full">
                        <label>Others</label>
                        <div class="checkbox-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px; margin-top: 10px;">
                            
                            <!-- Laptop Carry Bag -->
                            <label style="display: flex; align-items: center; gap: 10px; font-weight: normal; cursor: pointer;">
                                <input type="checkbox" name="asset_others[]" value="Laptop Carry Bag" style="width: 18px; height: 18px; cursor: pointer;">
                                <span>Laptop Carry Bag</span>
                            </label>

                            <!-- Power Adapter -->
                            <label style="display: flex; align-items: center; gap: 10px; font-weight: normal; cursor: pointer;">
                                <input type="checkbox" name="asset_others[]" value="Power Adapter" style="width: 18px; height: 18px; cursor: pointer;">
                                <span>Power Adapter</span>
                            </label>

                            <!-- Power Code -->
                            <label style="display: flex; align-items: center; gap: 10px; font-weight: normal; cursor: pointer;">
                                <input type="checkbox" name="asset_others[]" value="Power Code" style="width: 18px; height: 18px; cursor: pointer;">
                                <span>Power Code</span>
                            </label>

                            <!-- Wireless Mouse -->
                            <label style="display: flex; align-items: center; gap: 10px; font-weight: normal; cursor: pointer;">
                                <input type="checkbox" name="asset_others[]" value="Wireless Mouse" style="width: 18px; height: 18px; cursor: pointer;">
                                <span>Wireless Mouse</span>
                            </label>

                            <!-- Mobile -->
                            <label style="display: flex; align-items: center; gap: 10px; font-weight: normal; cursor: pointer;">
                                <input type="checkbox" name="asset_others[]" value="Mobile" style="width: 18px; height: 18px; cursor: pointer;">
                                <span>Mobile</span>
                            </label>

                            <!-- SIM Card -->
                            <label style="display: flex; align-items: center; gap: 10px; font-weight: normal; cursor: pointer;">
                                <input type="checkbox" name="asset_others[]" value="SIM Card" style="width: 18px; height: 18px; cursor: pointer;">
                                <span>SIM Card</span>
                            </label>

                        </div>
                    </div>

                    <!-- Remarks -->
                    <div class="field full" style="margin-top: 10px;">
                        <label>Remarks</label>
                        <textarea id="asset_remarks" name="asset_remarks" data-cap rows="2" placeholder="Any additional notes..."></textarea>
                    </div>

                    <!-- Section: Settings -->
                    <div class="field full" style="margin-top: 30px;">
                        <h3 style="border-bottom: 2px solid var(--border); padding-bottom: 5px; font-size: 14px; letter-spacing: 1px;">SETTINGS</h3>
                    </div>

                    <div class="field full">
                        <label>Domain User <span class="required">*</span></label>
                        <input type="text" 
                            id="asset_domain_user" 
                            name="asset_domain_user" 
                            placeholder="e.g. fronix\user" class="req" required>
                    </div>

                    <div class="field">
                        <label>LAN MAC ID <span class="required">*</span></label>
                        <input type="text" 
                            id="asset_lan_mac" 
                            name="asset_lan_mac" 
                            placeholder="00-00-00-00-00-00"
                            maxlength="17"
                            oninput="formatMAC(this)" class="req" required>
                    </div>

                    <div class="field">
                        <label>WIFI MAC ID <span class="required">*</span></label>
                        <input type="text" 
                            id="asset_wifi_mac" 
                            name="asset_wifi_mac" 
                            placeholder="00-00-00-00-00-00"
                            maxlength="17"
                            oninput="formatMAC(this)" class="req" required>
                    </div>
                </div>

                <div class="footer">
                    <button type="button" class="btn btn-ghost" onclick="switchMain('ptb')">Back</button>
                    <button type="button" onclick="goToAssetAgree()" class="btn btn-primary btn-next">Next</button>
                </div>
            </div>

            <div id="asset-agree" class="main-section">
                <h2>Asset Sign Off Agreement</h2>
                <p class="desc">Final legal declaration and signature.</p>

                <!-- Terms and Conditions Box -->
                <div style="background: var(--soft-bg); padding: 25px; border-radius: 12px; font-size: 13px; line-height: 1.7; margin-bottom: 20px; border: 1px solid var(--border); max-height: 400px; overflow-y: auto;">
                    
                    <p>By submitting this form, I confirm that I have received the listed assets and agree to the company policy regarding equipment maintenance and return procedures, including the following terms:</p>
                    
                    <ul style="padding-left: 20px; margin-bottom: 15px;">
                        <li>I undertake to use the asset only for the business and work of <strong><?php echo htmlspecialchars($company_name); ?></strong> and shall not use it for any unlawful or prohibited purpose.</li>
                        <li>I undertake not to load/use any unauthorized data (movies, songs, portable games, portable software, etc.) during use of the asset.</li>
                        <li>I undertake to take proper and reasonable care of the asset at all times, shall not misuse the same and take all necessary and adequate safeguard to protect the asset of <strong><?php echo htmlspecialchars($company_name); ?></strong>.</li>
                        <li>I agree that the asset shall be the property of <strong><?php echo htmlspecialchars($company_name); ?></strong> at all times and that I will not have any right, title, or interest in the said asset except using such asset during my employment. <strong><?php echo htmlspecialchars($company_name); ?></strong> reserves the right to take back the asset at any time without assigning any reason.</li>
                        <li>In case of loss of the laptop, I will immediately report the loss with all relevant information to the HR & IT Head.</li>
                        <li>In case of loss due to negligence (on or off premises), the company will recover the current market value of the laptop from me. The company may also impose penalties for the loss of sensitive information.</li>
                        <li>I agree to submit to random audits to check the physical presence and functional usability of the asset.</li>
                        <li>I undertake to maintain secrecy and confidentiality regarding all data. I shall not delete any data from the asset or official email.</li>
                        <li>I understand that I must not exchange my laptop with any other employee within the organization.</li>
                        <li>I understand that I cannot format, install, or change any settings of the laptop without necessary approvals.</li>
                        <li>I agree to defend and indemnify <strong><?php echo htmlspecialchars($company_name); ?></strong> against all claims, damages, or losses arising from the use of the asset.</li>
                        <li>Upon resignation or termination, I will hand over the asset to the IT Administrator (or HR) in good condition before leaving. Failure to do so authorizes <strong><?php echo htmlspecialchars($company_name); ?></strong> to file legal action.</li>
                    </ul>

                    <p><strong>The term of this agreement will be enforced until the last day of working in the organization.</strong></p>
                    
                    <hr style="border: 0; border-top: 1px solid var(--border); margin: 15px 0;">

                    <div style="display: flex; flex-direction: column; gap: 15px; margin-top: 10px;">
                
                        <!-- First Checkbox: Physical Receipt -->
                        <div style="display: flex; align-items: flex-start; gap: 12px;">
                            <input type="checkbox" id="agree_received" name="agree_received" required style="margin-top: 4px; cursor: pointer; width: 18px; height: 18px;">
                            <label for="agree_received" style="font-weight: 600; font-size: 13px; line-height: 1.5; cursor: pointer;">
                                I have received all the above stated items and I am satisfied with their working condition.
                            </label>
                        </div>

                        <!-- Second Checkbox: Terms & Conditions -->
                        <div style="display: flex; align-items: flex-start; gap: 12px;">
                            <input type="checkbox" id="agree_terms" name="agree_terms" required style="margin-top: 4px; cursor: pointer; width: 18px; height: 18px;">
                            <label for="agree_terms" style="font-weight: 600; font-size: 13px; line-height: 1.5; cursor: pointer;">
                                I acknowledge that I have read and understood the terms and conditions of this agreement and agree to abide by them.
                            </label>
                        </div>

                    </div>
                </div>

                <!-- Signature Section -->
                <div id="signature-section">
                    <button type="button" onclick="openSignaturePortal()" class="btn btn-ghost">
                        Sign on Mobile (Scan QR)
                    </button>
                    
                    <div id="qr-container" style="display:none; text-align:center; margin-top:15px;">
                        <p>Scan this with your phone to sign:</p>
                        <img id="qr-image" src="">
                        <p><small>Waiting for signature...</small></p>
                    </div>

                    <!-- Signature Preview Area -->
                    <div id="final-signature-display" style="display:none; border: 1px solid #e0e0e0; padding: 20px; border-radius: 8px; background-color: #f9f9f9; max-width: 400px; margin: 20px auto;">
                        
                        <!-- Status Header -->
                        <div style="margin-bottom: 15px; border-bottom: 2px solid green; padding-bottom: 5px;">
                            <p style="font-weight:bold; color:green; margin: 0; font-size: 14px;">✓ SIGNATURE DIGITALLY CAPTURED</p>
                        </div>

                        <!-- Captured Image -->
                        <div style="background: white; padding: 10px; border: 1px solid #ccc; display: inline-block; margin-bottom: 15px;">
                            <img id="captured-sig" src="" alt="User Signature" style="max-width: 250px; height: auto; display: block;">
                        </div>

                        <!-- Signer Credentials -->
                        <div style="text-align: left; margin-top: 10px; line-height: 1.6; color: #333;">
                            <div style="display: flex; justify-content: space-between; font-size: 13px;">
                                <span style="font-weight: bold; color: #666;">Name:</span>
                                <span id="display-name" style="text-transform: uppercase;">[Full Name]</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 13px;">
                                <span style="font-weight: bold; color: #666;">IC Number:</span>
                                <span id="display-ic">######-##-####</span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div style="margin-top: 20px;">
                            <button type="button" class="btn btn-ghost" onclick="openSignaturePortal()" style="font-size: 11px; text-decoration: underline; color: #0056b3; cursor: pointer; border: none; background: none;">
                                Edit or Re-sign
                            </button>
                        </div>
                    </div>
                    
                </div>

                <div class="footer">
                    <button type="button" class="btn btn-ghost" onclick="switchMain('asset-sign')">Back</button>
                    <button type="button" class="btn btn-success" onclick="validateAndGoToHandbook()">Next</button>
                </div>
            </div>

            <div id="handbook-section" class="main-section">
                <div class="modal-content"> <!-- ADD THIS WRAPPER -->
                    <h2>Employee Handbook</h2>
                    <p class="desc">Please review our handbook and acknowledge below.</p>

                    <!-- PDF Viewer -->
                    <?php
                    // Set the handbook path based on ID
                    switch ($company_id) {
                        case 1:
                            $handbook_path = "fronix HR (Employee) Group Handbook.pdf";
                            break;
                        case 2:
                            $handbook_path = "intralogyc HR (Employee) Group Handbook.pdf";
                            break;
                        case 3:
                            $handbook_path = "1st mical HR (Employee) Group Handbook.pdf";
                            break;
                        default:
                            $handbook_path = "fronix HR (Employee) Group Handbook.pdf";
                    }
                    ?>
                    <div style="margin-bottom: 20px; border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
                        <iframe 
                            src="/portal.intralogyc/uploads/handbook/<?php echo htmlspecialchars($handbook_path); ?>" 
                            width="100%" 
                            height="400px" 
                            style="border: none;">
                        </iframe>
                    </div>

                    <!-- Acknowledge Checkbox -->
                    <div style="background: #f9f9f9; padding: 15px; border-radius: 12px; display: flex; align-items: flex-start; gap: 12px; border: 1px solid #ddd;">
                        <input type="checkbox" id="handbook_check" name="handbook_check" required style="width: 18px; height: 18px;">
                        <label for="handbook_check" style="font-weight: 600; font-size: 13px;">
                            I hereby confirm that I have read and agreed to the Employee Handbook.
                        </label>
                    </div>

                    <div class="footer" style="margin-top: 20px; text-align: right;">
                        <button type="button" class="btn btn-ghost" onclick="closeHandbook()">Cancel</button>
                        <button type="submit" class="btn btn-success" id="final-submit-btn">
                            Submit Onboarding Form
                        </button>
                    </div>
                </div> <!-- END WRAPPER -->
            </div>
            
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectElements = document.querySelectorAll('.toggle-other');

        selectElements.forEach(select => {
            select.addEventListener('change', function() {
                // Get the ID of the target input from the data-target attribute
                const targetId = this.getAttribute('data-target');
                const otherInput = document.getElementById(targetId);

                if (this.value.toLowerCase() === 'others') {
                    otherInput.style.display = 'block';
                    otherInput.setAttribute('required', 'true'); // Make it mandatory if shown
                    otherInput.focus();
                } else {
                    otherInput.style.display = 'none';
                    otherInput.removeAttribute('required');
                    otherInput.value = ''; // Clear value if user changes back to a preset option
                }
            });
        });
    });
</script>

<script>

    /* =====================================================
    GLOBAL STEP STATE
    =====================================================*/
    let stepState = {
        personal: {
            mainCompleted: false,
            subCompleted: []
        },
        ptb: false,
        "asset-sign": false,
        "asset-agree": false
    };


    /* =====================================================
    MESSAGE POPUP
    =====================================================*/
    function showMessage(msg){

        let box=document.getElementById("formMessage");

        if(!box){
            box=document.createElement("div");
            box.id="formMessage";
            box.style.cssText=`
                position:fixed;
                top:20px;
                right:20px;
                background:#ff4d4f;
                color:#fff;
                padding:12px 18px;
                border-radius:6px;
                z-index:9999;
                font-size:14px;
            `;
            document.body.appendChild(box);
        }

        box.innerText=msg;

        setTimeout(()=>box.remove(),2500);
    }


    /* =====================================================
    MAIN TAB NAVIGATION
    =====================================================*/
    function switchMain(targetId){

        const order=["personal","ptb","asset-sign","asset-agree"];
        const targetIndex=order.indexOf(targetId);

        for(let i=0;i<targetIndex;i++){

            const step=order[i];

            if(step==="personal"){
                if(!stepState.personal.mainCompleted){
                    showMessage("Please complete previous steps first.");
                    return;
                }
            }
            else if(!stepState[step]){
                showMessage("Please complete previous steps first.");
                return;
            }
        }

        document.querySelectorAll('.p-tab')
            .forEach(t=>t.classList.toggle('active',t.dataset.target===targetId));

        document.querySelectorAll('.main-section')
            .forEach(s=>s.classList.toggle('active',s.id===targetId));

        const sidebar=document.getElementById('personalSidebar');
        const formBody=document.querySelector('.form-body');

        if(sidebar && formBody){
            if(targetId==="personal"){
                sidebar.style.display=window.innerWidth>768?'block':'flex';
                formBody.style.gridTemplateColumns='260px 1fr';
            }else{
                sidebar.style.display='none';
                formBody.style.gridTemplateColumns='1fr';
            }
        }
    }


    /* =====================================================
    PTB COMPLETE
    =====================================================*/
    function completePTB(){

        stepState.ptb=true;

        document
            .querySelector('.p-tab[data-target="ptb"]')
            ?.classList.add('completed');

        switchMain('asset-sign');
    }


    /* =====================================================
    SIGNATURE QR PORTAL
    =====================================================*/

    // 1. Define these ONCE at the top level so all functions see them
    window.userId = "<?php echo isset($user_id) ? $user_id : ''; ?>";
    let checkInterval = null;

    function openSignaturePortal() {
        const uniqueID = "ID-" + Math.random().toString(36).substr(2, 9);
        
        // Use the global window.userId we set at the top
        const currentUserId = window.userId;

        console.log("Starting Portal for User:", currentUserId, "Session:", uniqueID);

        // This hides the previous signature display so the QR code can be seen
        document.getElementById('final-signature-display').style.display = "none";

        // Construct the URL with BOTH IDs
        const signUrl = `https://dev.intralogyc.com/portal.intralogyc/register/sign-page.php?id=${uniqueID}&id_user=${currentUserId}`;

        // Update QR Code
        const qrImg = document.getElementById('qr-image');
        if (qrImg) {
            qrImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(signUrl)}`;
        }
        
        document.getElementById('qr-container').style.display = "block";
        
        // Start polling
        checkSignatureStatus(uniqueID);
    }

    function checkSignatureStatus(sessionId) {
        // Clear any existing timer before starting a new one
        if (checkInterval) clearInterval(checkInterval);

        checkInterval = setInterval(() => {
            const currentUID = window.userId; 
            // Ensure path matches your save_sig.php logic: sig_USERID_SESSIONID.png
           // Defining a clear base URL to match your new structure
            const baseUrl = "https://dev.intralogyc.com/portal.intralogyc/uploads/sigs/";
            const imgFileName = `sig_${currentUID}_${sessionId}.png`;
            const imgPath = baseUrl + imgFileName;
            
            console.log("Checking path:", imgPath);
            
            const img = new Image();
            // Append timestamp to bypass browser cache
            img.src = imgPath + "?t=" + Date.now();

            img.onload = function() {
                console.log("Signature found on server!");
                clearInterval(checkInterval);
                
                const displayImg = document.getElementById('captured-sig');
                if (displayImg) {
                    displayImg.src = imgPath + "?t=" + Date.now();
                    
                    displayImg.onload = function() {
                        document.getElementById('final-signature-display').style.display = "block";
                        document.getElementById('qr-container').style.display = "none";
                        
                        // Mark state as complete
                        stepState["asset-sign"] = true;
                        const tab = document.querySelector('.p-tab[data-target="asset-sign"]');
                        if(tab) tab.classList.add('completed');
                    };
                }
            };
            
            img.onerror = function() {
                // This is expected while the user is still drawing; 
                // the interval will just try again in 3 seconds.
            };

        }, 3000);
    }

    /* =====================================================
    AGREEMENT COMPLETE
    =====================================================*/
    function validateAndGoToHandbook() {

        const received = document.getElementById('agree_received');
        const terms = document.getElementById('agree_terms');

        // ❌ REQUIRE SIGNATURE FIRST
        if (!stepState["asset-sign"]) {
            showMessage("Please complete signature first.");
            return;
        }

        // ❌ CHECKBOX VALIDATION
        if (!received?.checked || !terms?.checked) {
            showMessage("Please acknowledge both checkboxes.");
            return;
        }

        // ✅ MARK COMPLETED
        stepState["asset-agree"] = true;

        document
            .querySelector('.p-tab[data-target="asset-agree"]')
            ?.classList.add('completed');

        // optional: lock signature step visually too
        document
            .querySelector('.p-tab[data-target="asset-sign"]')
            ?.classList.add('completed');

        // OPEN HANDBOOK
        document.getElementById('handbook-section').style.display = 'block';
    }

    function closeHandbook(){
        document.getElementById('handbook-section').style.display='none';
    }


    /* =====================================================
    PERSONAL PARTICULAR FORM (SUB STEPS)
    =====================================================*/

    const steps=[
    'detail','dependant','edu','emergency',
    'bank','epf','socso','tax'
    ];

    let currentStep=0;

    function showSection(id){

        document.querySelectorAll('.sub-section')
            .forEach(s=>s.classList.remove('active'));

        document.getElementById(id)?.classList.add('active');

        document.querySelectorAll('.s-tab')
            .forEach(t=>t.classList.remove('active'));

        document.querySelector(`.s-tab[data-sub="${id}"]`)
            ?.classList.add('active');

        currentStep=steps.indexOf(id);
    }


    function validateStep(stepId){

        const section=document.getElementById(stepId);
        const fields=section.querySelectorAll('.req');

        let valid=true;

        fields.forEach(field=>{
            if(field.offsetParent===null) return;

            if(!field.value.trim()){
                valid=false;
                field.style.border="2px solid red";
            }else{
                field.style.border="";
            }
        });

        return valid;
    }


    function nextSection(){

        const stepId=steps[currentStep];

        if(!validateStep(stepId)){
            showMessage("Please complete all required fields.");
            return;
        }

        markCompleted(stepId);

        if(currentStep<steps.length-1){
            currentStep++;
            showSection(steps[currentStep]);
        }
        else{

            stepState.personal.mainCompleted=true;

            document
                .querySelector('.p-tab[data-target="personal"]')
                ?.classList.add('completed');

            switchMain('ptb');
        }
    }


    function prevSection(){
        if(currentStep>0){
            currentStep--;
            showSection(steps[currentStep]);
        }
    }


    function markCompleted(stepId){

        if(!stepState.personal.subCompleted.includes(stepId)){
            stepState.personal.subCompleted.push(stepId);
        }

        document
            .querySelector(`.s-tab[data-sub="${stepId}"]`)
            ?.classList.add('completed');
    }


    function isSubStepUnlocked(index){
        return index===0 ||
        stepState.personal.subCompleted.includes(steps[index-1]);
    }


    /* =====================================================
    DOM READY INITIALIZER
    =====================================================*/
    document.addEventListener("DOMContentLoaded",function(){

        /* top tabs */
        document.querySelectorAll('.p-tab').forEach(tab=>{
            tab.addEventListener('click',()=>{
                switchMain(tab.dataset.target);
            });
        });

        /* sidebar tabs */
        document.querySelectorAll('.s-tab').forEach(tab=>{
            tab.addEventListener('click',function(){

                const target=this.dataset.sub;
                const index=steps.indexOf(target);

                if(isSubStepUnlocked(index)){
                    showSection(target);
                }else{
                    showMessage("Please complete previous steps first.");
                }
            });
        });

        /* init first section */
        showSection(steps[0]);

    });

</script>

<script>
    function goToAssetAgree(){

        const stepId = "asset-sign";

        // use your existing validator
        if(!validateStep(stepId)){
            showMessage("Please complete all required fields.");
            return;
        }

        // mark completed
        stepState["asset-sign"] = true;

        const tab = document.querySelector('.p-tab[data-target="asset-sign"]');
        if(tab) tab.classList.add('completed');

        // go next tab
        switchMain('asset-agree');
    }
</script>

<script>
    function confirmAssetAgreement(){

        const received = document.getElementById('agree_received');
        const terms = document.getElementById('agree_terms');

        // ❌ CHECK SIGNATURE FIRST
        if (!stepState["asset-sign"]) {
            showMessage("Please complete signature first.");
            return;
        }

        // ❌ CHECKBOX VALIDATION
        if(!received.checked || !terms.checked){
            alert("Please tick all checkboxes before continuing.");
            return;
        }

        // ✅ MARK COMPLETED
        stepState["asset-agree"] = true;

        const tab = document.querySelector('.p-tab[data-target="asset-agree"]');
        if(tab) tab.classList.add('completed');

        // OPEN HANDBOOK
        document.getElementById('handbook-section').style.display = "block";
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        toggleSignatureLock();

        document.getElementById('agree_received')?.addEventListener('change', toggleSignatureLock);
        document.getElementById('agree_terms')?.addEventListener('change', toggleSignatureLock);
    });

    function toggleSignatureLock() {

        const received = document.getElementById('agree_received');
        const terms = document.getElementById('agree_terms');

        const signatureBox = document.getElementById('signature-section');

        const isAllowed = received?.checked && terms?.checked;

        if (!signatureBox) return;

        if (isAllowed) {
            signatureBox.style.pointerEvents = "auto";
            signatureBox.style.opacity = "1";
        } else {
            signatureBox.style.pointerEvents = "none";
            signatureBox.style.opacity = "0.3";

            // optional reset signature state if user unticks
            stepState["asset-sign"] = false;
        }
    }
</script>

<script>
    document.getElementById('staff_id').addEventListener('blur', function() {
        const staffId = this.value.trim();
        const inputField = this;

        if (staffId.length > 0) {
            const formData = new FormData();
            formData.append('staff_id', staffId);

            // We use ../ to go from /register/form/ID up to /register/
            fetch('../check_staff.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                // Use .trim() on the data in case PHP sends extra spaces or newlines
                const result = data.trim();
                
                if (result === 'exists') {
                    alert("Staff ID '" + staffId + "' is already registered in our system.");
                    inputField.value = ''; // Clear the input
                    inputField.style.borderColor = 'red';
                    inputField.focus(); // Force them back to the field
                } else {
                    inputField.style.borderColor = '#e2e8f0';
                }
            })
            .catch(error => {
                console.error('Check failed:', error);
            });
        }
    });

    document.getElementById('masterForm').addEventListener('submit', function(e) {
        e.preventDefault(); // Stop the page from reloading

        const form = e.target;
        const btn = document.getElementById('final-submit-btn');
        
        // 1. Basic Validation Check
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // 2. Visual Feedback
        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';
        btn.disabled = true;

        // 3. Gather ALL data (including files from asset-sign, handbook, etc.)
        const formData = new FormData(form);

        // 4. Send to Backend
        // This logic goes inside your form's 'submit' event listener
        fetch('../submit_onboarding.php', {
            method: 'POST',
            body: new FormData(this) // 'this' refers to your form
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                Swal.fire({
                    title: '<strong>Submission Received!</strong>',
                    icon: 'success',
                    html: data.message, // Uses the message from your PHP
                    showCloseButton: true,
                    focusConfirm: false,
                    confirmButtonText: '<i class="fa fa-thumbs-up"></i> Understood!',
                    confirmButtonColor: '#28a745',
                    customClass: {
                        popup: 'animated fadeInDown' // Optional: adds animation
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect or refresh after they click the button
                        window.location.href = '/portal.intralogyc/login_nosaml';
                    }
                });
            } else {
                Swal.fire({
                    title: 'Oops...',
                    text: 'Something went wrong with your submission.',
                    icon: 'error',
                    confirmButtonColor: '#d33'
                });
            }
        })
        .catch(error => {
            Swal.fire('Error', 'Could not connect to the server.', 'error');
        });
    });
</script>

<!-- Show Popup When User Refresh / Leave Page -->
<script id="refresh-warning">
    let formSubmitted = false;

    // mark when form submitted
    document.querySelector("form").addEventListener("submit", function () {
        formSubmitted = true;
    });

    window.addEventListener("beforeunload", function (e) {

        if (!formSubmitted) {
            e.preventDefault();
            e.returnValue = '';
        }

    });
</script>

<script>
    document.addEventListener('input', function (e) {

        if (e.target.hasAttribute('data-upper')) {
            e.target.value = e.target.value.toUpperCase();
            return;
        }

        if (e.target.hasAttribute('data-cap')) {
            e.target.value = e.target.value.replace(/\b\w/g, c => c.toUpperCase());
        }

    });
</script>

<script>

    // =======================
    // FORMAT FUNCTION
    // =======================
    function formatId(type, input) {

        if (type === 'ic') {

            let value = input.value.replace(/[^0-9]/g, '');
            value = value.substring(0, 12);

            let p1 = value.substring(0, 6);
            let p2 = value.substring(6, 8);
            let p3 = value.substring(8, 12);

            input.value = p2
                ? p1 + '-' + p2 + (p3 ? '-' + p3 : '')
                : p1;

        } 
        else if (type === 'passport') {

            input.value = input.value
                .replace(/[^a-zA-Z0-9]/g, '')
                .toUpperCase();
        } 
        else {
            input.value = '';
        }
    }

    // =======================
    // MAIN FIELD (USER)
    // =======================
    const idType = document.getElementById('id_type');
    const idNumber = document.getElementById('id_number');

    idType.addEventListener('change', function () {
        idNumber.value = '';

        idNumber.placeholder = this.value === 'ic'
            ? '850101-14-1234'
            : 'A1234567';
    });

    idNumber.addEventListener('input', function () {
        formatId(idType.value, idNumber);
    });


    // =======================
    // SPOUSE FIELD
    // =======================
    const spouseType = document.getElementById('spouse_id_type');
    const spouseNumber = document.getElementById('spouse_ic');

    spouseType.addEventListener('change', function () {
        spouseNumber.value = '';

        spouseNumber.placeholder = this.value === 'ic'
            ? '850101-14-1234'
            : 'A1234567';
    });

    spouseNumber.addEventListener('input', function () {
        formatId(spouseType.value, spouseNumber);
    });

</script>

<script>
    document.getElementById('hp_no').addEventListener('blur', function () {
        let value = this.value.trim();

        // remove spaces, dashes, brackets
        value = value.replace(/[\s-]/g, '');

        // convert local 0 prefix to +60
        if (value.startsWith('0')) {
            value = '+60' + value.substring(1);
        }

        // ensure it starts with +
        if (!value.startsWith('+')) {
            value = '+' + value;
        }

        this.value = value;
    });

    document.getElementById('emergency_phone').addEventListener('blur', function () {
        let value = this.value.trim();

        // remove spaces, dashes
        value = value.replace(/[\s-]/g, '');

        // convert local format starting with 0
        if (value.startsWith('0')) {
            value = '+60' + value.substring(1);
        }

        // ensure plus sign
        if (!value.startsWith('+')) {
            value = '+' + value;
        }

        this.value = value;
    });

</script>

<!-- One-time Auto Sync Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        function syncAllFields() {
            // 1. NAME SYNC (Source: first_name, last_name)
            const fname = document.getElementById('first_name')?.value || '';
            const lname = document.getElementById('last_name')?.value || '';
            const fullName = (fname + ' ' + lname).trim();

            const ptbName = document.getElementById('ptb_employee_name');
            const assetName = document.getElementById('asset_employee_name');
            const displayName = document.getElementById('display-name');

            if (ptbName) ptbName.value = fullName;
            if (assetName) assetName.value = fullName;

            if (displayName) {
                displayName.textContent = fullName || '[Full Name]';
            }

            // 2. EPF SYNC (Source: epf_member_no)
            const epfVal = document.getElementById('epf_member_no')?.value || '';
            const ptbEpf = document.getElementById('ptb_epf_no');
            if (ptbEpf) ptbEpf.value = epfVal;

            // 3. STAFF ID SYNC (Source: staff_id)
            const staffVal = document.getElementById('staff_id')?.value || '';
            const assetStaff = document.getElementById('asset_staff_id');
            if (assetStaff) assetStaff.value = staffVal;

            // 4. IC NUMBER SYNC (Source: id_number)
            // Fix: Changed source to 'id_number' and target to 'asset_ic'
            const icVal = document.getElementById('id_number')?.value || '';
            const assetIc = document.getElementById('asset_ic');
            const displayIC = document.getElementById('display-ic');

            if (assetIc) assetIc.value = icVal;

            if (displayIC) {
                displayIC.textContent = icVal || '######-##-####';
            }

            // 5. CONTACT SYNC (Source: hp_no)
            // Fix: Changed source to 'hp_no' and target to 'asset_contact'
            const contactVal = document.getElementById('hp_no')?.value || '';
            const assetContact = document.getElementById('asset_contact');
            if (assetContact) assetContact.value = contactVal;

            // 6. EMAIL SYNC (Source: email_company)
            // Fix: Changed source to 'email_company' and target to 'asset_email'
            const emailVal = document.getElementById('email_company')?.value || '';
            const assetEmail = document.getElementById('asset_email');
            if (assetEmail) assetEmail.value = emailVal;
        }

        // =====================
        // LISTENERS
        // =====================
        // List only the fields that the user actually TYPES into
        const sourceFields = [
            'first_name',
            'last_name',
            'epf_member_no',
            'staff_id',
            'id_number',    // The main IC field
            'hp_no',        // The main HP field
            'email_company' // The main Email field
        ];

        sourceFields.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', syncAllFields);
            }
        });

        // Run once on load to catch any pre-filled data
        syncAllFields();
    });
</script>

<!-- Implement a strict 00-00-00-00-00-00 format that automatically inserts -->
<script>
    function formatMAC(input) {
        // 1. Remove everything that isn't a Hex character (0-9, A-F)
        let value = input.value.toUpperCase().replace(/[^A-F0-9]/g, '');
        
        // 2. Break the string into chunks of 2
        let formattedValue = "";
        for (let i = 0; i < value.length && i < 12; i++) {
            // Add a hyphen before every 2nd character (except the first one)
            if (i > 0 && i % 2 === 0) {
                formattedValue += "-";
            }
            formattedValue += value[i];
        }
        
        // 3. Set the value back to the input
        input.value = formattedValue;
    }
</script>

<!-- Calculate the age automatically when a user selects their date of birth -->
<script>
    function calculateAge() {
        const dobInput = document.getElementById('dob').value;
        const ageInput = document.getElementById('age');

        if (!dobInput) {
            ageInput.value = '';
            return;
        }

        const birthDate = new Date(dobInput);
        const today = new Date();

        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();

        // If today's month is before the birth month, 
        // OR if it's the birth month but today's date is before the birth date, 
        // subtract one year.
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }

        // Ensure age isn't negative (for future dates)
        ageInput.value = age >= 0 ? age : 0;
    }

    // Restrict inputs to only allow characters (letters) and prevent numbers.
    document.querySelectorAll('.char-only').forEach(input => {
        input.addEventListener('input', function() {
            // 1. Remove non-letters and non-spaces
            let val = this.value.replace(/[^a-zA-Z\s]/g, '');
            
            // 2. Replace multiple spaces with a single space
            this.value = val.replace(/\s\s+/g, ' ');
        });
    });

    // Allow only numbers and the plus sign (+) while blocking all letters (abc) and other symbols
    document.querySelectorAll('.phone-val').forEach(input => {
        input.addEventListener('input', function() {
            // Replace any character that is NOT a number or a plus sign
            this.value = this.value.replace(/[^0-9+]/g, '');

            // Optional: Prevent the "+" sign from being typed anywhere except the start
            if (this.value.includes('+', 1)) {
                this.value = this.value.charAt(0) + this.value.slice(1).replace(/\+/g, '');
            }
        });
    });
</script>

</body>
</html>