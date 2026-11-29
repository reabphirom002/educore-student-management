<?php
include 'templates/header.php';

// ====================================================================
// ACTION HANDLERS (CREATE, UPDATE, DELETE)
// ====================================================================

// Handle Add/Edit Section
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_section'])) {
    $section_id = $_POST['section_id'];
    $grade_id = $_POST['grade_id'];
    $section_name_en = $_POST['section_name_en'];
    $section_name_kh = $_POST['section_name_kh'];
    $teacher_name = $_POST['teacher_name'];

    if (empty($section_id)) { // Add New
        $sql = "INSERT INTO sections (grade_id, section_name_en, section_name_kh, teacher_name) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $grade_id, $section_name_en, $section_name_kh, $teacher_name);
    } else { // Update
        $sql = "UPDATE sections SET grade_id=?, section_name_en=?, section_name_kh=?, teacher_name=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssi", $grade_id, $section_name_en, $section_name_kh, $teacher_name, $section_id);
    }
    $stmt->execute();
    header("Location: classes.php");
    exit();
}

// Handle Delete Section
if (isset($_GET['delete'])) {
    $section_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM sections WHERE id = ?");
    $stmt->bind_param("i", $section_id);
    $stmt->execute();
    header("Location: classes.php");
    exit();
}


// ====================================================================
// DATA FETCHING FOR DISPLAY AND MODAL
// ====================================================================

$education_levels = [
    'preschool' => ['lang_key' => 'preschool', 'icon' => 'bi-flower1'],
    'primary' => ['lang_key' => 'primary_education', 'icon' => 'bi-book'],
    'lower_secondary' => ['lang_key' => 'lower_secondary', 'icon' => 'bi-journal-bookmark'],
    'upper_secondary' => ['lang_key' => 'upper_secondary', 'icon' => 'bi-mortarboard'],
    'higher_education' => ['lang_key' => 'higher_education', 'icon' => 'bi-building']
];

$lang_col = $_SESSION['lang'] == 'kh' ? 'kh' : 'en';

// Fetch data for the main display accordion
$sql = "SELECT g.id as grade_id, g.name_en as grade_name_en, g.name_kh as grade_name_kh, g.education_level, s.id as section_id, s.section_name_en, s.section_name_kh, s.teacher_name FROM grades g LEFT JOIN sections s ON g.id = s.grade_id ORDER BY g.id, s.id";
$result = $conn->query($sql);
$grouped_data = [];
while ($row = $result->fetch_assoc()) {
    $level = $row['education_level'];
    $grade_id = $row['grade_id'];
    if (!isset($grouped_data[$level][$grade_id])) {
        $grouped_data[$level][$grade_id] = ['details' => ['name_en' => $row['grade_name_en'], 'name_kh' => $row['grade_name_kh']], 'sections' => []];
    }
    if ($row['section_id'] !== null) {
        $grouped_data[$level][$grade_id]['sections'][] = $row;
    }
}

// Fetch all grades for the "Add/Edit" modal dropdown
$grades_sql = "SELECT id, name_{$lang_col} as grade_name FROM grades ORDER BY id";
$grades_result = $conn->query($grades_sql);
?>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3><i class="bi bi-diagram-3-fill"></i> <?php echo $lang['class_management_by_level']; ?></h3>
        <!-- ADD NEW SECTION BUTTON -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#sectionModal">
            <i class="bi bi-plus-circle-fill"></i> <?php echo $lang['add_section']; ?>
        </button>
    </div>
    <div class="card-body">
        <div class="accordion" id="educationLevelAccordion">
            <?php foreach ($education_levels as $level_key => $level_info): ?>
                <?php if (isset($grouped_data[$level_key])): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-level-<?php echo $level_key; ?>">
                                <i class="bi <?php echo $level_info['icon']; ?> me-2"></i>
                                <strong><?php echo $lang[$level_info['lang_key']]; ?></strong>
                            </button>
                        </h2>
                        <div id="collapse-level-<?php echo $level_key; ?>" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <div class="accordion" id="gradeAccordion-<?php echo $level_key; ?>">
                                    <?php foreach ($grouped_data[$level_key] as $grade_id => $grade_data): ?>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-grade-<?php echo $grade_id; ?>">
                                                    <?php echo htmlspecialchars($grade_data['details']['name_' . $lang_col]); ?>
                                                </button>
                                            </h2>
                                            <div id="collapse-grade-<?php echo $grade_id; ?>" class="accordion-collapse collapse">
                                                <div class="accordion-body p-0">
                                                    <?php if (!empty($grade_data['sections'])): ?>
                                                        <div class="table-responsive">
                                                            <table class="table table-hover table-bordered mb-0">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th><?php echo $lang['no_short']; ?></th>
                                                                        <th><?php echo $lang['section_name']; ?> (EN)</th>
                                                                        <th><?php echo $lang['section_name']; ?> (KH)</th>
                                                                        <th><?php echo $lang['teacher_name']; ?></th>
                                                                        <!-- ACTION COLUMN -->
                                                                        <th><?php echo $lang['action']; ?></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php $counter = 1;
                                                                    foreach ($grade_data['sections'] as $section): ?>
                                                                        <tr>
                                                                            <td><?php echo $counter++; ?></td>
                                                                            <td><?php echo htmlspecialchars($section['section_name_en']); ?></td>
                                                                            <td><?php echo htmlspecialchars($section['section_name_kh']); ?></td>
                                                                            <td><?php echo htmlspecialchars($section['teacher_name']); ?></td>
                                                                            <td>
                                                                                <!-- EDIT BUTTON -->
                                                                                <button class="btn btn-sm btn-warning editBtn"
                                                                                    data-id="<?php echo $section['section_id']; ?>"
                                                                                    data-grade_id="<?php echo $section['grade_id']; ?>"
                                                                                    data-name_en="<?php echo htmlspecialchars($section['section_name_en']); ?>"
                                                                                    data-name_kh="<?php echo htmlspecialchars($section['section_name_kh']); ?>"
                                                                                    data-teacher="<?php echo htmlspecialchars($section['teacher_name']); ?>"
                                                                                    data-bs-toggle="modal" data-bs-target="#sectionModal">
                                                                                    <i class="bi bi-pencil-square"></i>
                                                                                </button>
                                                                                <!-- DELETE BUTTON -->
                                                                                <a href="classes.php?delete=<?php echo $section['section_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('<?php echo $lang['delete_section_confirm']; ?>')">
                                                                                    <i class="bi bi-trash-fill"></i>
                                                                                </a>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endforeach; ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    <?php else: ?>
                                                        <p class="p-3 text-muted">No sections found for this grade.</p>
                                                    <?php endif; ?>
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

<!-- Add/Edit Section Modal -->
<div class="modal fade" id="sectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="classes.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><?php echo $lang['add_section']; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="section_id" id="section_id">
                    <div class="mb-3">
                        <label for="grade_id" class="form-label"><?php echo $lang['grade']; ?></label>
                        <select class="form-select" id="grade_id" name="grade_id" required>
                            <option value=""><?php echo $lang['select_grade']; ?></option>
                            <?php while ($grade = $grades_result->fetch_assoc()): ?>
                                <option value="<?php echo $grade['id']; ?>"><?php echo htmlspecialchars($grade['grade_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="section_name_en" class="form-label"><?php echo $lang['section_name']; ?> (EN)</label>
                        <input type="text" class="form-control" id="section_name_en" name="section_name_en" required>
                    </div>
                    <div class="mb-3">
                        <label for="section_name_kh" class="form-label"><?php echo $lang['section_name']; ?> (KH)</label>
                        <input type="text" class="form-control" id="section_name_kh" name="section_name_kh" required>
                    </div>
                    <div class="mb-3">
                        <label for="teacher_name" class="form-label"><?php echo $lang['teacher_name']; ?></label>
                        <input type="text" class="form-control" id="teacher_name" name="teacher_name">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $lang['close']; ?></button>
                    <button type="submit" name="save_section" class="btn btn-primary"><?php echo $lang['save']; ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sectionModal = document.getElementById('sectionModal');
        const modalTitle = document.getElementById('modalTitle');

        sectionModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const form = this.querySelector('form');
            form.reset();

            const sectionIdInput = this.querySelector('#section_id');

            if (button.classList.contains('editBtn')) {
                modalTitle.textContent = '<?php echo $lang['edit_section']; ?>';
                sectionIdInput.value = button.dataset.id;
                this.querySelector('#grade_id').value = button.dataset.grade_id;
                this.querySelector('#section_name_en').value = button.dataset.name_en;
                this.querySelector('#section_name_kh').value = button.dataset.name_kh;
                this.querySelector('#teacher_name').value = button.dataset.teacher;
            } else {
                modalTitle.textContent = '<?php echo $lang['add_section']; ?>';
                sectionIdInput.value = '';
            }
        });
    });
</script>

<?php include 'templates/footer.php'; ?>