<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$company_id = $_SESSION['company_id'];
$company_name = $_SESSION['company_name'];

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        $title = cleanInput($_POST['title']);
        $location = cleanInput($_POST['location']);
        $duration = cleanInput($_POST['duration']);
        $stipend = cleanInput($_POST['stipend']);
        $last_date = cleanInput($_POST['last_date']);
        $description = cleanInput($_POST['description']);
        $requirements = cleanInput($_POST['requirements']);

        if (empty($title)) $errors['title'] = 'Internship title is required';
        if (empty($location)) $errors['location'] = 'Location is required';
        if (empty($duration)) $errors['duration'] = 'Duration is required';
        if (empty($stipend)) $errors['stipend'] = 'Stipend is required';
        if (empty($last_date)) $errors['last_date'] = 'Last date to apply is required';

        if (empty($errors)) {
            $stmt = $pdo->prepare("INSERT INTO internships (company_id, title, location, duration, stipend, last_date, description, requirements) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$company_id, $title, $location, $duration, $stipend, $last_date, $description, $requirements])) {
                $success = 'Internship added successfully!';
            } else {
                $errors['general'] = 'Failed to add internship. Please try again.';
            }
        }
    } elseif ($action == 'update') {
        $internship_id = (int)$_POST['internship_id'];
        $title = cleanInput($_POST['title']);
        $location = cleanInput($_POST['location']);
        $duration = cleanInput($_POST['duration']);
        $stipend = cleanInput($_POST['stipend']);
        $last_date = cleanInput($_POST['last_date']);
        $description = cleanInput($_POST['description']);
        $requirements = cleanInput($_POST['requirements']);
        $status = cleanInput($_POST['status']);

        if (empty($title)) $errors['title'] = 'Internship title is required';
        if (empty($location)) $errors['location'] = 'Location is required';
        if (empty($duration)) $errors['duration'] = 'Duration is required';
        if (empty($stipend)) $errors['stipend'] = 'Stipend is required';
        if (empty($last_date)) $errors['last_date'] = 'Last date to apply is required';

        if (empty($errors)) {
            $stmt = $pdo->prepare("UPDATE internships SET title = ?, location = ?, duration = ?, stipend = ?, last_date = ?, description = ?, requirements = ?, status = ? WHERE id = ? AND company_id = ?");
            if ($stmt->execute([$title, $location, $duration, $stipend, $last_date, $description, $requirements, $status, $internship_id, $company_id])) {
                $success = 'Internship updated successfully!';
            } else {
                $errors['general'] = 'Failed to update internship. Please try again.';
            }
        }
    } elseif ($action == 'delete') {
        $internship_id = (int)$_POST['internship_id'];
        $stmt = $pdo->prepare("DELETE FROM internships WHERE id = ? AND company_id = ?");
        if ($stmt->execute([$internship_id, $company_id])) {
            $success = 'Internship deleted successfully!';
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM internships WHERE company_id = ? ORDER BY created_at DESC");
$stmt->execute([$company_id]);
$internships = $stmt->fetchAll();

$total_internships = count($internships);
$active_internships = count(array_filter($internships, function($i) { return $i['status'] == 'active'; }));
$inactive_internships = $total_internships - $active_internships;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Internship Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <h2>Internship Portal</h2>
            <div class="navbar-user">
                <span>Welcome, <?php echo htmlspecialchars($company_name); ?></span>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </nav>

        <?php if ($success): ?>
            <div class="alert alert-success" style="margin-bottom: 20px;"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-error" style="margin-bottom: 20px;"><?php echo $errors['general']; ?></div>
        <?php endif; ?>

        <div class="stats-row">
            <div class="stat-card">
                <h3><?php echo $total_internships; ?></h3>
                <p>Total Internships</p>
            </div>
            <div class="stat-card">
                <h3 style="color: #28a745;"><?php echo $active_internships; ?></h3>
                <p>Active Internships</p>
            </div>
            <div class="stat-card">
                <h3 style="color: #dc3545;"><?php echo $inactive_internships; ?></h3>
                <p>Inactive Internships</p>
            </div>
        </div>

        <div class="internships-section">
            <div class="section-header">
                <h2>Internship Opportunities</h2>
                <button class="btn btn-success" onclick="openAddModal()">+ Add Internship</button>
            </div>

            <div class="internships-grid">
                <?php if (empty($internships)): ?>
                    <div class="empty-state">
                        <h3>No Internships Found</h3>
                        <p>You haven't added any internship opportunities yet.</p>
                        <button class="btn btn-success" onclick="openAddModal()">Add Your First Internship</button>
                    </div>
                <?php else: ?>
                    <?php foreach ($internships as $internship): ?>
                        <div class="internship-card" id="internship-<?php echo $internship['id']; ?>">
                            <div class="internship-card-header">
                                <h3><?php echo htmlspecialchars($internship['title']); ?></h3>
                                <span class="status-badge status-<?php echo $internship['status']; ?>">
                                    <?php echo ucfirst($internship['status']); ?>
                                </span>
                            </div>

                            <div class="internship-details">
                                <div class="detail-item">
                                    <label>Location</label>
                                    <span><?php echo htmlspecialchars($internship['location']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>Duration</label>
                                    <span><?php echo htmlspecialchars($internship['duration']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>Stipend</label>
                                    <span><?php echo htmlspecialchars($internship['stipend']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>Last Date to Apply</label>
                                    <span><?php echo date('d M Y', strtotime($internship['last_date'])); ?></span>
                                </div>
                            </div>

                            <?php if ($internship['description']): ?>
                                <div class="internship-description">
                                    <strong>Description:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($internship['description'])); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($internship['requirements']): ?>
                                <div class="internship-description">
                                    <strong>Requirements:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($internship['requirements'])); ?>
                                </div>
                            <?php endif; ?>

                            <div class="internship-actions">
                                <button class="btn btn-warning" onclick='openEditModal(<?php echo json_encode($internship); ?>)'>Edit</button>
                                <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this internship?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="internship_id" value="<?php echo $internship['id']; ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="modal-container" id="addModal">
        <div class="modal">
            <div class="modal-header">
                <h2>Add New Internship</h2>
                <button class="close-modal" onclick="closeModal('addModal')">&times;</button>
            </div>
            <form method="POST" action="" id="addForm">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Internship Title *</label>
                        <input type="text" name="title" required placeholder="e.g., Web Development Internship">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Location *</label>
                            <input type="text" name="location" required placeholder="e.g., New Delhi, India">
                        </div>
                        <div class="form-group">
                            <label>Duration *</label>
                            <input type="text" name="duration" required placeholder="e.g., 3 Months">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Stipend *</label>
                            <input type="text" name="stipend" required placeholder="e.g., Rs. 10,000 / month">
                        </div>
                        <div class="form-group">
                            <label>Last Date to Apply *</label>
                            <input type="date" name="last_date" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Internship Description</label>
                        <textarea name="description" rows="4" placeholder="Describe the internship role, responsibilities, etc."></textarea>
                    </div>

                    <div class="form-group">
                        <label>Requirements / Skills Required</label>
                        <textarea name="requirements" rows="3" placeholder="List required skills, qualifications, etc."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="width: auto;">Add Internship</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-container" id="editModal">
        <div class="modal">
            <div class="modal-header">
                <h2>Edit Internship</h2>
                <button class="close-modal" onclick="closeModal('editModal')">&times;</button>
            </div>
            <form method="POST" action="" id="editForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="internship_id" id="edit_internship_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Internship Title *</label>
                        <input type="text" name="title" id="edit_title" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Location *</label>
                            <input type="text" name="location" id="edit_location" required>
                        </div>
                        <div class="form-group">
                            <label>Duration *</label>
                            <input type="text" name="duration" id="edit_duration" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Stipend *</label>
                            <input type="text" name="stipend" id="edit_stipend" required>
                        </div>
                        <div class="form-group">
                            <label>Last Date to Apply *</label>
                            <input type="date" name="last_date" id="edit_last_date" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Internship Description</label>
                        <textarea name="description" id="edit_description" rows="4"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Requirements / Skills Required</label>
                        <textarea name="requirements" id="edit_requirements" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit_status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="width: auto;">Update Internship</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.add('active');
            document.getElementById('addForm').reset();
        }

        function openEditModal(internship) {
            document.getElementById('editModal').classList.add('active');
            document.getElementById('edit_internship_id').value = internship.id;
            document.getElementById('edit_title').value = internship.title;
            document.getElementById('edit_location').value = internship.location;
            document.getElementById('edit_duration').value = internship.duration;
            document.getElementById('edit_stipend').value = internship.stipend;
            document.getElementById('edit_last_date').value = internship.last_date;
            document.getElementById('edit_description').value = internship.description || '';
            document.getElementById('edit_requirements').value = internship.requirements || '';
            document.getElementById('edit_status').value = internship.status;
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        document.querySelectorAll('.modal-container').forEach(function(modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.remove('active');
                }
            });
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-container.active').forEach(function(modal) {
                    modal.classList.remove('active');
                });
            }
        });

        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(function() { alert.style.display = 'none'; }, 500);
            });
        }, 5000);
    </script>
</body>
</html>
