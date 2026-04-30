<?php
require_once 'config/ErrorHandler.php';
require_once 'config/Database.php';
require_once 'models/User.php';

use App\Config\ErrorHandler;
use App\Models\User;

$errorHandler = ErrorHandler::getInstance();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = new User();
    
    // Set user properties
    $user->name = $_POST['name'] ?? '';
    $user->email = $_POST['email'] ?? '';
    $user->password = $_POST['password'] ?? '';
    $user->phone = $_POST['phone'] ?? '';
    $user->address = $_POST['address'] ?? '';
    $user->gender = $_POST['gender'] ?? '';
    $user->skills = isset($_POST['skills']) ? implode(',', $_POST['skills']) : '';
    $user->country = $_POST['country'] ?? '';
    $user->birth_date = $_POST['birth_date'] ?? '';

    if ($user->create()) {
        // Clear any old success messages and set new one
        header("Location: index.php?created=1");
        exit();
    }
}

// Show success message if redirected after successful creation
$successMessage = '';
if (isset($_GET['created'])) {
    $successMessage = "User created successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h2 class="mb-0">User Registration Form</h2>
                    </div>
                    <div class="card-body">
                        <?php
                        // Display success message
                        if ($successMessage):
                        ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($successMessage); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php
                        // Display errors
                        $errorHandler->displayErrors();
                        ?>

                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?php echo $errorHandler->getError('name') ? 'is-invalid' : ''; ?>" 
                                           id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                                    <?php if($errorHandler->getError('name')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('name')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control <?php echo $errorHandler->getError('email') ? 'is-invalid' : ''; ?>" 
                                           id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                    <?php if($errorHandler->getError('email')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('email')); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control <?php echo $errorHandler->getError('password') ? 'is-invalid' : ''; ?>" 
                                           id="password" name="password" required>
                                    <?php if($errorHandler->getError('password')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('password')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control <?php echo $errorHandler->getError('phone') ? 'is-invalid' : ''; ?>" 
                                           id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required>
                                    <?php if($errorHandler->getError('phone')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('phone')); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control <?php echo $errorHandler->getError('address') ? 'is-invalid' : ''; ?>" 
                                          id="address" name="address" rows="3" required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                                <?php if($errorHandler->getError('address')): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('address')); ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gender <span class="text-danger">*</span></label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="male" value="male" 
                                           <?php echo (($_POST['gender'] ?? '') === 'male') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="female" value="female" 
                                           <?php echo (($_POST['gender'] ?? '') === 'female') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
                                <?php if($errorHandler->getError('gender')): ?>
                                    <div class="text-danger small mt-1"><?php echo htmlspecialchars($errorHandler->getError('gender')); ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Skills</label><br>
                                <?php 
                                $skillsOptions = ['PHP', 'JavaScript', 'Python', 'Java'];
                                $selectedSkills = $_POST['skills'] ?? [];
                                foreach ($skillsOptions as $skill): 
                                ?>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="skills[]" value="<?php echo $skill; ?>" 
                                               <?php echo in_array($skill, $selectedSkills) ? 'checked' : ''; ?>>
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
                                        <option value="Egypt" <?php echo (($_POST['country'] ?? '') === 'Egypt') ? 'selected' : ''; ?>>Egypt</option>
                                        <option value="USA" <?php echo (($_POST['country'] ?? '') === 'USA') ? 'selected' : ''; ?>>USA</option>
                                        <option value="UK" <?php echo (($_POST['country'] ?? '') === 'UK') ? 'selected' : ''; ?>>UK</option>
                                        <option value="Canada" <?php echo (($_POST['country'] ?? '') === 'Canada') ? 'selected' : ''; ?>>Canada</option>
                                        <option value="Australia" <?php echo (($_POST['country'] ?? '') === 'Australia') ? 'selected' : ''; ?>>Australia</option>
                                    </select>
                                    <?php if($errorHandler->getError('country')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('country')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="birth_date" class="form-label">Birth Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control <?php echo $errorHandler->getError('birth_date') ? 'is-invalid' : ''; ?>" 
                                           id="birth_date" name="birth_date" value="<?php echo htmlspecialchars($_POST['birth_date'] ?? ''); ?>" required>
                                    <?php if($errorHandler->getError('birth_date')): ?>
                                        <div class="invalid-feedback"><?php echo htmlspecialchars($errorHandler->getError('birth_date')); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <a href="display.php" class="btn btn-secondary">View All Users</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>