<?php
// Fetch user data from the API
$apiUrl = 'https://randomuser.me/api/?results=1';
$response = file_get_contents($apiUrl);
$data = json_decode($response, true);
$user = $data['results'][0];

// Extract user information
$firstName = $user['name']['first'];
$lastName = $user['name']['last'];
$gender = ucfirst($user['gender']);
$phone = $user['phone'];
$image = $user['picture']['large'];
$locationNum = ucfirst($user['location']['street']['number']);
$locationStreet = $user['location']['street']['name'];
$locationCity = $user['location']['city'];
$locationCountry = $user['location']['country'];
$dateOfBirth = ucfirst($user['dob']['date']);
$age = (date("Y") - ucfirst($user['dob']['date']));

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 48px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            text-align: center;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 24px;
            border: 5px solid #667eea;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
            object-fit: cover;
        }

        .name {
            font-size: 32px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .info-card {
            background: linear-gradient(135deg, #f6f8fb 0%, #eef2f7 100%);
            border-radius: 16px;
            padding: 24px;
            margin-top: 24px;
            text-align: left;
        }

        .info-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(102, 126, 234, 0.1);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-size: 14px;
            font-weight: 600;
            color: #667eea;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            width: 100px;
        }

        .info-value {
            font-size: 16px;
            color: #2d3748;
            flex: 1;
        }

        .refresh-btn {
            margin-top: 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.4);
            text-decoration: none;
            display: inline-block;
        }

        .refresh-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(102, 126, 234, 0.6);
        }

        .refresh-btn:active {
            transform: translateY(0);
        }
    </style>
</head>

<body>
    <div class="container">
        <img src="<?php echo htmlspecialchars($image); ?>" alt="Profile" class="profile-image">
        <h1 class="name"><?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></h1>

        <div class="info-card">
            <div class="info-item">
                <div class="info-label">Gender</div>
                <div class="info-value"><?php echo htmlspecialchars($gender); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Phone</div>
                <div class="info-value"><?php echo htmlspecialchars($phone); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Address</div>
                <div class="info-value"><?php echo htmlspecialchars($locationNum . ' ' . $locationStreet . ' ' . $locationCity); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Date of birth</div>
                <div class="info-value"><?php echo htmlspecialchars($dateOfBirth); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Age</div>
                <div class="info-value"><?php echo htmlspecialchars($age . ' years'); ?></div>
            </div>
        </div>

        <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="refresh-btn">Load New User</a>
        <button onclick="window.print()" class="refresh-btn">🖨 Print this page</button>
    </div>
</body>

</html>