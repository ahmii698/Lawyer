




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Kanun By SMIU</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@600;700;800&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #aa9166; /* 🔥 Brown background */
        }

        .service {
            padding: 80px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            font-family: 'EB Garamond', serif;
            font-size: 42px;
            font-weight: 700;
            color: #fff; /* White heading on brown */
        }

        .service-item {
            background: #fff;
            padding: 35px 30px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 0 25px rgba(0,0,0,.15);
            transition: 0.3s;
            margin-bottom: 30px;
        }

        .service-item:hover {
            transform: translateY(-8px);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            background: #aa9166;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .service-icon i {
            font-size: 32px;
            color: #fff;
        }

        .service-item h3 {
            font-family: 'EB Garamond', serif;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #333;
        }

        .service-item p {
            font-size: 15px;
            color: #666;
        }

        .service-item ul {
            text-align: left;
            margin-top: 15px;
            padding-left: 18px;
        }

        .service-item ul li {
            font-size: 14px;
            color: #444;
            margin-bottom: 5px;
        }

        .service-item .btn {
            margin-top: 15px;
            background: #aa9166;
            color: #fff;
            border-radius: 30px;
            padding: 8px 22px;
            font-size: 14px;
            border: none;
        }

        .service-item .btn:hover {
            background: #6b5427;
        }
    </style>
</head>

<body>

<?php
include "conn.php";

$categories = [
    "Criminal"  => ["icon"=>"fa-gavel", "desc"=>"Criminal law deals with crimes, prosecution, and punishment."],
    "Family"    => ["icon"=>"fa-users", "desc"=>"Family law covers marriage, divorce, custody, and adoption."],
    "Civil"     => ["icon"=>"fa-landmark", "desc"=>"Civil law handles disputes between individuals and property matters."],
    "Corporate" => ["icon"=>"fa-hand-holding-usd", "desc"=>"Corporate law focuses on business, contracts, and compliance."],
    "Tax"       => ["icon"=>"fa-globe", "desc"=>"Tax law deals with tax planning, disputes, and regulations."],
    "Property"  => ["icon"=>"fa-home", "desc"=>"Property law focuses on ownership, leasing, and disputes."]
];
?>

<div class="service">
    <div class="container">
        <div class="section-header">
            <h2>Our Practice Areas</h2>
        </div>

        <div class="row">
        <?php foreach ($categories as $type => $info): ?>

        <?php
        $q = mysqli_query(
            $conn,
            "SELECT * FROM lawyers 
             WHERE status='active' AND lawyer_type='$type'"
        );
        ?>

        <div class="col-lg-4 col-md-6">
            <div class="service-item">
                <div class="service-icon">
                    <i class="fa <?php echo $info['icon']; ?>"></i>
                </div>

                <h3><?php echo $type; ?> Law</h3>
                <p><?php echo $info['desc']; ?></p>

                <ul>
                    <?php if(mysqli_num_rows($q) > 0): ?>
                        <?php while($lawyer = mysqli_fetch_assoc($q)): ?>
                            <li>
                                <?php echo htmlspecialchars($lawyer['full_name']); ?>
                                (<?php echo $lawyer['experience_years']; ?> yrs)
                            </li>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <li style="color:#999;font-style:italic;">
                            No lawyers available
                        </li>
                    <?php endif; ?>
                </ul>

                <a href="category_lawyers.php?type=<?php echo $type; ?>" class="btn">
                    View Lawyers
                </a>
            </div>
        </div>

        <?php endforeach; ?>
        </div>
    </div>
</div>

</body>
</html>
