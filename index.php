
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StudySync - Welcome</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eaf4ff, #d8eaff);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            color: #263445;
        }

        .welcome-card {
            background: white;
            max-width: 750px;
            width: 100%;
            padding: 65px 45px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 10px 35px rgba(36, 119, 232, 0.12);
        }

        .logo {
            font-size: 55px;
            margin-bottom: 20px;
        }

        h1 {
            color: #2477e8;
            font-size: 42px;
            margin-bottom: 15px;
        }

        h2 {
            font-size: 25px;
            margin-bottom: 15px;
        }

        .description {
            color: #718096;
            font-size: 16px;
            line-height: 1.7;
            max-width: 520px;
            margin: 0 auto 30px;
        }

        .features {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 35px;
        }

        .feature {
            background: #edf5ff;
            color: #2477e8;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: bold;
        }

        .start-btn {
            display: inline-block;
            background: linear-gradient(135deg, #2477e8, #559bff);
            color: white;
            padding: 15px 35px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .start-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 18px rgba(36, 119, 232, 0.25);
        }

        .footer {
            margin-top: 35px;
            color: #9aa8b8;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="welcome-card">

        <div class="logo">📚</div>

        <h1>StudySync</h1>

        <h2>Plan Better. Study Smarter.</h2>

        <p class="description">
            Stay organized, manage your study tasks, track your progress
            and never miss an important deadline.
        </p>

        <div class="features">
            <div class="feature">📝 Task Management</div>
            <div class="feature">📊 Progress Tracking</div>
            <div class="feature">📅 Study Calendar</div>
        </div>

        <a href="http://localhost/StudySync/dashboard.php?filter=all" class="start-btn">
            Get Started →
        </a>

        <p class="footer">
            Your personal study planner
        </p>

    </div>

</body>
</html>
