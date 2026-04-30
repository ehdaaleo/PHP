<?php
require_once 'config/ErrorHandler.php';
require_once 'config/Database.php';
require_once 'models/User.php';

use App\Config\ErrorHandler;
use App\Models\User;

$errorHandler = ErrorHandler::getInstance();
$user = new User();

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: display.php");
    exit();
}

$user->id = $_GET['id'];

if (!$user->readOne()) {
    header("Location: display.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user->name = $_POST['name'] ?? '';
    $user->email = $_POST['email'] ?? '';
    $user->phone = $_POST['phone'] ?? '';
    $user->address = $_POST['address'] ?? '';
    $user->gender = $_POST['gender'] ?? '';
    $user->skills = isset($_POST['skills']) ? implode(',', $_POST['skills']) : '';
    $user->country = $_POST['country'] ?? '';
    $user->birth_date = $_POST['birth_date'] ?? '';
    
    // Handle password - only update if a new one is provided
    if (!empty($_POST['password'])) {
        $user->password = $_POST['password'];
    } else {
        $user->password = $_POST['current_password'] ?? '';
    }

    if ($user->update()) {
        header("Location: display.php?updated=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h2 class="mb-0">Edit User</h2>
                    </div>
                    <div class="card-body">
                        <?php
                        // Display errors
                        $errorHandler->displayErrors();
                        ?>

                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?php echo $errorHandler->getError('name') ? 'is-invalid' : ''; ?>" 
                                           id="name" name="name" value="<?php echo htmlspecialchars($user->name); ?>" required>
                                    <?php if($errorHandler->getError('name')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('name')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control <?php echo $errorHandler->getError('email') ? 'is-invalid' : ''; ?>" 
                                           id="email" name="email" value="<?php echo htmlspecialchars($user->email); ?>" required>
                                    <?php if($errorHandler->getError('email')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('email')); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">New Password (leave empty to keep current)</label>
                                    <input type="password" class="form-control <?php echo $errorHandler->getError('password') ? 'is-invalid' : ''; ?>" 
                                           id="password" name="password">
                                    <?php if($errorHandler->getError('password')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('password')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control <?php echo $errorHandler->getError('phone') ? 'is-invalid' : ''; ?>" 
                                           id="phone" name="phone" value="<?php echo htmlspecialchars($user->phone); ?>" required>
                                    <?php if($errorHandler->getError('phone')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('phone')); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Hidden field to store current password -->
                            <input type="hidden" name="current_password" value="<?php echo htmlspecialchars($user->password); ?>">

                            <div class="mb-3">
                                <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control <?php echo $errorHandler->getError('address') ? 'is-invalid' : ''; ?>" 
                                          id="address" name="address" rows="3" required><?php echo htmlspecialchars($user->address); ?></textarea>
                                <?php if($errorHandler->getError('address')): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('address')); ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gender <span class="text-danger">*</span></label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="male" value="male" 
                                           <?php echo ($user->gender == 'male') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="female" value="female" 
                                           <?php echo ($user->gender == 'female') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
                                <?php if($errorHandler->getError('gender')): ?>
                                    <div class="text-danger small mt-1"><?php echo htmlspecialchars($errorHandler->getError('gender')); ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Skills</label><br>
                                <?php 
                                $skillsArray = explode(',', $user->skills);
                                $skillsOptions = ['PHP', 'JavaScript', 'Python', 'Java'];
                                foreach ($skillsOptions as $skill): 
                                ?>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="skills[]" value="<?php echo $skill; ?>" 
                                               <?php echo in_array($skill, $skillsArray) ? 'checked' : ''; ?>>
                                        <label class="form-check-label"><?php echo $skill; ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
                                    <select class="form-select <?php echo $errorHandler->getError('country') ? 'is-invalid' : ''; ?>" 
                                            id="country" name="country" required>
                                        <option value="">Select Country</option>
                                        <option value="Egypt" <?php echo ($user->country == 'Egypt') ? 'selected' : ''; ?>>Egypt</option>
                                        <option value="USA" <?php echo ($user->country == 'USA') ? 'selected' : ''; ?>>USA</option>
                                        <option value="UK" <?php echo ($user->country == 'UK') ? 'selected' : ''; ?>>UK</option>
                                        <option value="Canada" <?php echo ($user->country == 'Canada') ? 'selected' : ''; ?>>Canada</option>
                                        <option value="Australia" <?php echo ($user->country == 'Australia') ? 'selected' : ''; ?>>Australia</option>
                                    </select>
                                    <?php if($errorHandler->getError('country')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('country')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="birth_date" class="form-label">Birth Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control <?php echo $errorHandler->getError('birth_date') ? 'is-invalid' : ''; ?>" 
                                           id="birth_date" name="birth_date" value="<?php echo htmlspecialchars($user->birth_date); ?>" required>
                                    <?php if($errorHandler->getError('birth_date')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('birth_date')); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="display.php" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-warning">Update User</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>