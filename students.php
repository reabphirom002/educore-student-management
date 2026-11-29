<?php
include 'templates/header.php';

// ====================================================================
// ACTION HANDLERS WITH CORRECT LOGIC
// ====================================================================

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // This is the logic that was missing
    if (isset($_POST['save_student'])) {
        $id = $_POST['student_id'];
        $name_en = $_POST['name_en'];
        $name_kh = $_POST['name_kh'];
        $gender = $_POST['gender'];
        $dob = $_POST['dob'];
        $section_id = $_POST['section_id'];

        if (empty($id)) { // Add New
            $sql = "INSERT INTO students (name_en, name_kh, gender, dob, section_id) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssi", $name_en, $name_kh, $gender, $dob, $section_id);
        } else { // Update
            $sql = "UPDATE students SET name_en=?, name_kh=?, gender=?, dob=?, section_id=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssii", $name_en, $name_kh, $gender, $dob, $section_id, $id);
        }
        $stmt->execute(); // Execute the query to save data

        header("Location: students.php");
        exit();
    }
}

if (isset($_GET['delete'])) {
    // This is the delete logic
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: students.php");
    exit();
}

// ====================================================================
// DATA FETCHING (This part was correct)
// ====================================================================

$lang_col = $_SESSION['lang'] == 'kh' ? 'kh' : 'en';

$sql = "SELECT s.*, 
               sec.section_name_{$lang_col} as section_name,
               g.name_{$lang_col} as grade_name,
               g.education_level
        FROM students s
        JOIN sections sec ON s.section_id = sec.id
        JOIN grades g ON sec.grade_id = g.id
        ORDER BY g.education_level, g.id, sec.id, s.id";
$result = $conn->query($sql);

$grouped_data = [];
while ($row = $result->fetch_assoc()) {
    $level = $row['education_level'];
    $grade_name = $row['grade_name'];
    $grouped_data[$level][$grade_name][] = $row;
}

$level_map = [
    'preschool' => 'preschool',
    'primary' => 'primary_education',
    'lower_secondary' => 'lower_secondary',
    'upper_secondary' => 'upper_secondary',
    'higher_education' => 'higher_education'
];

$sections_sql = "SELECT g.id as grade_id, g.name_{$lang_col} as grade_name, s.id as section_id, s.section_name_{$lang_col} as section_name FROM grades g JOIN sections s ON g.id = s.grade_id ORDER BY g.id, s.id";
$sections_result = $conn->query($sections_sql);
$sections_for_dropdown = [];
while ($row = $sections_result->fetch_assoc()) {
    $sections_for_dropdown[$row['grade_name']][] = $row;
}
?>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3><i class="bi bi-people-fill"></i> <?php echo $lang['student_list']; ?></h3>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal">
            <i class="bi bi-plus-circle-fill"></i> <?php echo $lang['add_student']; ?>
        </button>
    </div>
    <div class="card-body">

        <!-- Outer Accordion (By Education Level) -->
        <div class="accordion" id="educationLevelStudentAccordion">
            <?php foreach ($level_map as $level_key => $lang_key): ?>
                <?php if (isset($grouped_data[$level_key])): ?>
                    <?php
                    $total_students_in_level = 0;
                    foreach ($grouped_data[$level_key] as $students_in_grade) {
                        $total_students_in_level += count($students_in_grade);
                    }
                    ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-level-<?php echo $level_key; ?>">
                                <strong><?php echo $lang[$lang_key]; ?></strong>
                                <span class="badge bg-primary ms-2"><?php echo $total_students_in_level; ?> Students</span>
                            </button>
                        </h2>
                        <div id="collapse-level-<?php echo $level_key; ?>" class="accordion-collapse collapse" data-bs-parent="#educationLevelStudentAccordion">
                            <div class="accordion-body">
                                <!-- Inner Accordion (By Grade) -->
                                <div class="accordion" id="gradeStudentAccordion-<?php echo $level_key; ?>">
                                    <?php foreach ($grouped_data[$level_key] as $grade_name => $students_in_grade): ?>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-grade-<?php echo md5($grade_name); ?>">
                                                    <?php echo htmlspecialchars($grade_name); ?>
                                                    <span class="badge bg-secondary ms-2"><?php echo count($students_in_grade); ?> Students</span>
                                                </button>
                                            </h2>
                                            <div id="collapse-grade-<?php echo md5($grade_name); ?>" class="accordion-collapse collapse" data-bs-parent="#gradeStudentAccordion-<?php echo $level_key; ?>">
                                                <div class="accordion-body p-0">
                                                    <div class="table-responsive">
                                                        <table class="table table-hover table-bordered mb-0">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th><?php echo $lang['no_short']; ?></th>
                                                                    <th><?php echo $lang['name_en']; ?></th>
                                                                    <th><?php echo $lang['name_kh']; ?></th>
                                                                    <th>Section</th>
                                                                    <th><?php echo $lang['dob']; ?></th>
                                                                    <th><?php echo $lang['action']; ?></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php $counter = 1;
                                                                foreach ($students_in_grade as $row): ?>
                                                                    <tr>
                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td><?php echo htmlspecialchars($row['name_en']); ?></td>
                                                                        <td><?php echo htmlspecialchars($row['name_kh']); ?></td>
                                                                        <td><?php echo htmlspecialchars($row['section_name']); ?></td>
                                                                        <td><?php echo $row['dob']; ?></td>
                                                                        <td>
                                                                            <button class="btn btn-sm btn-warning editBtn" data-id="<?php echo $row['id']; ?>" data-name_en="<?php echo htmlspecialchars($row['name_en']); ?>" data-name_kh="<?php echo htmlspecialchars($row['name_kh']); ?>" data-gender="<?php echo $row['gender']; ?>" data-dob="<?php echo $row['dob']; ?>" data-section_id="<?php echo $row['section_id']; ?>" data-bs-toggle="modal" data-bs-target="#studentModal"><i class="bi bi-pencil-square"></i></button>
                                                                            <a href="students.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('<?php echo $lang['delete_confirm']; ?>')"><i class="bi bi-trash-fill"></i></a>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Add/Edit Student Modal (No changes needed here) -->
<div class="modal fade" id="studentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="students.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><?php echo $lang['add_student']; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="student_id" id="student_id">
                    <div class="mb-3">
                        <label for="name_en" class="form-label"><?php echo $lang['name_en']; ?></label>
                        <input type="text" class="form-control" id="name_en" name="name_en" required>
                    </div>
                    <div class="mb-3">
                        <label for="name_kh" class="form-label"><?php echo $lang['name_kh']; ?></label>
                        <input type="text" class="form-control" id="name_kh" name="name_kh" required>
                    </div>
                    <div class="mb-3">
                        <label for="gender" class="form-label"><?php echo $lang['gender']; ?></label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="Male"><?php echo $lang['male']; ?></option>
                            <option value="Female"><?php echo $lang['female']; ?></option>
                            <option value="Other"><?php echo $lang['other']; ?></option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="dob" class="form-label"><?php echo $lang['dob']; ?></label>
                        <input type="date" class="form-control" id="dob" name="dob" required>
                    </div>
                    <div class="mb-3">
                        <label for="section_id" class="form-label"><?php echo $lang['class']; ?></label>
                        <select class="form-select" id="section_id" name="section_id" required>
                            <option value=""><?php echo $lang['select_class']; ?></option>
                            <?php foreach ($sections_for_dropdown as $grade_name => $sections): ?>
                                <optgroup label="<?php echo htmlspecialchars($grade_name); ?>">
                                    <?php foreach ($sections as $section): ?>
                                        <option value="<?php echo $section['section_id']; ?>">
                                            <?php echo htmlspecialchars($section['section_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $lang['close']; ?></button>
                    <button type="submit" name="save_student" class="btn btn-primary"><?php echo $lang['save']; ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Javascript for modal stays the same
    document.addEventListener('DOMContentLoaded', function() {
        const studentModal = document.getElementById('studentModal');
        studentModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const form = this.querySelector('form');
            form.reset();
            const modalTitle = this.querySelector('.modal-title');
            const studentIdInput = this.querySelector('#student_id');

            if (button.classList.contains('editBtn')) {
                modalTitle.textContent = '<?php echo $lang['edit_student']; ?>';
                studentIdInput.value = button.dataset.id;
                this.querySelector('#name_en').value = button.dataset.name_en;
                this.querySelector('#name_kh').value = button.dataset.name_kh;
                this.querySelector('#gender').value = button.dataset.gender;
                this.querySelector('#dob').value = button.dataset.dob;
                this.querySelector('#section_id').value = button.dataset.section_id;
            } else {
                modalTitle.textContent = '<?php echo $lang['add_student']; ?>';
                studentIdInput.value = '';
            }
        });
    });
</script>

<?php include 'templates/footer.php'; ?>