<?php
include("session.php");
// include your DB connection file

// Fetch admin info
$userQuery = mysqli_query($con, "SELECT * FROM admin");
$userData = mysqli_fetch_assoc($userQuery);

$lastname ="Admin";
$useremail = $userData['email'];
$profilePic = !empty($userData['profile_path']) ? 'uploads/' . $userData['profile_path'] : 'uploads/a.jpg';

// Get selected sort option
$selectedSort = isset($_GET['sort']) ? $_GET['sort'] : 'username_asc';

// Determine ORDER BY clause with table aliases
switch ($selectedSort) {
    case 'username_asc':
        $orderBy = "u.firstname ASC, u.lastname ASC";
        break;
    case 'username_desc':
        $orderBy = "u.firstname DESC, u.lastname DESC";
        break;
    case 'category_asc':
        $orderBy = "e.expensecategory ASC";
        break;
    case 'category_desc':
        $orderBy = "e.expensecategory DESC";
        break;
    case 'amount_asc':
        $orderBy = "e.expense ASC";
        break;
    case 'amount_desc':
        $orderBy = "e.expense DESC";
        break;
    default:
        $orderBy = "u.firstname ASC, u.lastname ASC";
        break;
}

// Fetch expenses joined with users, applying sorting
$exp_fetched = mysqli_query($con, "
    SELECT e.expense_id, u.firstname, u.lastname, e.expense, e.expensedate, e.expensecategory
    FROM expenses AS e
    JOIN users AS u ON e.user_id = u.user_id
    ORDER BY $orderBy
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Expense Manager - Manage Expenses</title>

<link href="css/bootstrap.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<script src="js/feather.min.js"></script>

<style>
     .shadow-lg {
  box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important; /* default */
}

/* custom version */
.shadow-lg.custom-color {
  box-shadow: 0 1rem 3rem rgba(188, 18, 210, 0.5) !important; /* blue example */
}

      table.table tbody tr:nth-child(odd) {
    background-color: #f3c7efff; /* light gray */
  }
  table.table tbody tr:nth-child(even) {
    background-color: #ffe6f2; /* white */
  }

  /* Example: highlight on hover */
  table.table tbody tr:hover {
    background-color: #f397c3ff !important; /* light pink */
  }
.try {
  font-size: 28px;
  color: #333;
  padding: 15px 0px 5px 0px;
}
.user {
  text-align: center;
  padding: 20px 0;
}
.user img {
  margin-bottom: 10px;
}
</style>
</head>

<body>
<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="border-right" id="sidebar-wrapper" style="background-color: #ce9cdfff">
      <div class="user">
        <img class="img img-fluid rounded-circle" src="<?php echo $profilePic; ?>" width="120" alt="Profile Picture">
        <h5><?php echo htmlspecialchars($lastname); ?></h5>
        <p><?php echo htmlspecialchars($useremail); ?></p>
      </div>
      <div class="sidebar-heading"style="color:#333;">Management</div>
      <div class="list-group list-group-flush">
        <a href="view_user.php"class="list-group-item list-group-item-action"><span data-feather="plus-square"></span>View Users</a>    
        <a href="view_expense.php" class="list-group-item list-group-item-action"><span data-feather="dollar-sign"></span> View Expenses</a>
        <a href="view_category.php" class="list-group-item list-group-item-action"><span data-feather="file-text"></span> View Category</a>
        <a href="view_suggestion.php" class="list-group-item list-group-item-action"><span data-feather="message-square"></span> Suggestion Box</a>  
      </div>
      <div class="sidebar-heading" style="color:#333">Settings </div>
      <div class="list-group list-group-flush">
        <a href="logout.php" class="list-group-item list-group-item-action"><span data-feather="power"></span> Logout</a>
      </div>
    </div>
    <!-- /#sidebar-wrapper -->

    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light border-bottom" style="background-color: #ce9cdfff">
            <button class="toggler" type="button" id="menu-toggle" style="background-color: #ce9cdfff" aria-expanded="false">
                <span data-feather="menu"></span>
            </button>
            <div class="col-md-11 text-center">
                <h3 class="try">Manage Expenses</h3>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row justify-content-center ">
                <div class="col-md-6">
                    <form method="GET" action="">
                        <div class="form-group mt-3">
    <label for="sort">Sort By:</label>
    
    <select class="form-control shadow-lg" id="sort" name="sort" onchange="this.form.submit()">
        <option value="username_asc" <?php if ($selectedSort === 'username_asc') echo 'selected'; ?>>User Name (A-Z)</option>
        <option value="username_desc" <?php if ($selectedSort === 'username_desc') echo 'selected'; ?>>User Name (Z-A)</option>
        <option value="category_asc" <?php if ($selectedSort === 'category_asc') echo 'selected'; ?>>Category (A-Z)</option>
        <option value="category_desc" <?php if ($selectedSort === 'category_desc') echo 'selected'; ?>>Category (Z-A)</option>
        <option value="amount_asc" <?php if ($selectedSort === 'amount_asc') echo 'selected'; ?>>Amount (Minimum)</option>
        <option value="amount_desc" <?php if ($selectedSort === 'amount_desc') echo 'selected'; ?>>Amount (Maximum)</option>
    </select>
</div>

                    </form>

                    <br>
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr class="text-center" style="background-color: #ce9cdfff;">
                                <th>Sl No.</th>
                                <th >Expense_ID</th>
                                <th colspan="2">User Name</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Expense Category</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                        <?php $count=1; while ($row = mysqli_fetch_array($exp_fetched)) { ?>
                            <tr>
                                <td class="text-center"><?php echo $count; ?></td>
                                <td class="text-center"><?php echo $row['expense_id']; ?></td>
                                <td class="text-center"><?php echo $row['firstname']; ?></td>
                                <td class="text-center"><?php echo $row['lastname']; ?></td>
                                <td class="text-center"><?php echo $row['expensedate']; ?></td>
                                <td class="text-center"><?php echo $row['expense']; ?></td>
                                <td class="text-center"><?php echo $row['expensecategory']; ?></td>
                               
                            </tr>
                        <?php $count++; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/jquery.slim.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/Chart.min.js"></script>
<script>
    $("#menu-toggle").click(function(e) {
        e.preventDefault();
        $("#wrapper").toggleClass("toggled");
    });
    feather.replace();
</script>
</body>
</html>
