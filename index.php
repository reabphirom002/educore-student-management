<?php
include 'templates/header.php';

// --- DATA FETCHING FOR DASHBOARD ---

// 1. Count Total Students
$student_count = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];

// 2. Count Total Sections (Classrooms)
$section_count = $conn->query("SELECT COUNT(*) as total FROM sections")->fetch_assoc()['total'];

// 3. Count Total Unique Teachers
$teacher_count = $conn->query("SELECT COUNT(DISTINCT teacher_name) as total FROM sections WHERE teacher_name IS NOT NULL AND teacher_name != ''")->fetch_assoc()['total'];

// 4. Count Total Grades (Levels)
$grade_count = $conn->query("SELECT COUNT(*) as total FROM grades")->fetch_assoc()['total'];

// 5. Fetch 5 Recently Added Students
$lang_col = $_SESSION['lang'] == 'kh' ? 'kh' : 'en';
$recent_students_sql = "SELECT s.name_{$lang_col} as student_name, s.dob, g.name_{$lang_col} as grade_name
                        FROM students s
                        JOIN sections sec ON s.section_id = sec.id
                        JOIN grades g ON sec.grade_id = g.id
                        ORDER BY s.id DESC
                        LIMIT 5";
$recent_students_result = $conn->query($recent_students_sql);

// 6. Data for the Chart (Students per Education Level)
$chart_data_sql = "SELECT 
                        g.education_level, 
                        COUNT(s.id) as student_count
                    FROM students s
                    JOIN sections sec ON s.section_id = sec.id
                    JOIN grades g ON sec.grade_id = g.id
                    GROUP BY g.education_level
                    ORDER BY FIELD(g.education_level, 'preschool', 'primary', 'lower_secondary', 'upper_secondary', 'higher_education')";
$chart_result = $conn->query($chart_data_sql);

$chart_labels = [];
$chart_values = [];
$level_map = [
    'preschool' => $lang['preschool'],
    'primary' => $lang['primary_education'],
    'lower_secondary' => $lang['lower_secondary'],
    'upper_secondary' => $lang['upper_secondary'],
    'higher_education' => $lang['higher_education']
];
while ($row = $chart_result->fetch_assoc()) {
    // Use the language map to get the translated label
    $chart_labels[] = $level_map[$row['education_level']];
    $chart_values[] = $row['student_count'];
}

?>

<!-- Custom CSS for the new Dashboard -->
<style>
    body {
        background-color: #f0f2f5;
    }

    .stat-card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: none;
        border-left: 5px solid;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .stat-card-body {
        padding: 1.5rem;
    }

    .stat-card .stat-icon {
        font-size: 3rem;
        opacity: 0.2;
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
    }

    .stat-card-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #888;
        text-transform: uppercase;
    }

    .stat-card-value {
        font-size: 2.2rem;
        font-weight: 700;
        color: #333;
    }

    .border-primary {
        border-color: #4e73df !important;
    }

    .border-success {
        border-color: #1cc88a !important;
    }

    .border-info {
        border-color: #36b9cc !important;
    }

    .border-warning {
        border-color: #f6c23e !important;
    }

    .chart-card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
    }
</style>

<div class="container-fluid py-4">
    <!-- Stat Cards Row -->
    <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card border-primary">
                <div class="stat-card-body">
                    <div class="stat-card-title"><?php echo $lang['total_students']; ?></div>
                    <div class="stat-card-value"><?php echo $student_count; ?></div>
                    <i class="bi bi-people-fill stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card border-success">
                <div class="stat-card-body">
                    <div class="stat-card-title"><?php echo $lang['total_classes']; ?></div>
                    <div class="stat-card-value"><?php echo $section_count; ?></div>
                    <i class="bi bi-door-open-fill stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card border-info">
                <div class="stat-card-body">
                    <div class="stat-card-title"><?php echo $lang['total_teachers']; ?></div>
                    <div class="stat-card-value"><?php echo $teacher_count; ?></div>
                    <i class="bi bi-person-video3 stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stat-card border-warning">
                <div class="stat-card-body">
                    <div class="stat-card-title"><?php echo $lang['total_grades']; ?></div>
                    <div class="stat-card-value"><?php echo $grade_count; ?></div>
                    <i class="bi bi-bar-chart-steps stat-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row (Chart and Recent Students) -->
    <div class="row">
        <!-- Chart Column -->
        <div class="col-lg-7 mb-4">
            <div class="chart-card">
                <h5 class="mb-3"><?php echo $lang['students_by_level']; ?></h5>
                <canvas id="myBarChart"></canvas>
            </div>
        </div>
        <!-- Recent Students Column -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><?php echo $lang['recently_added_students']; ?></h5>
                    <a href="students.php" class="btn btn-sm btn-outline-primary"><?php echo $lang['view_all_students']; ?> &rarr;</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <tbody>
                                <?php if ($recent_students_result->num_rows > 0): ?>
                                    <?php while ($row = $recent_students_result->fetch_assoc()): ?>
                                        <tr>
                                            <td class="ps-3">
                                                <div class="fw-bold"><?php echo htmlspecialchars($row['student_name']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($row['grade_name']); ?></small>
                                            </td>
                                            <td class="text-end pe-3"><?php echo $row['dob']; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td class="text-center p-3"><?php echo $lang['no_students_found']; ?></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Bar Chart Example
    const ctx = document.getElementById('myBarChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: '<?php echo $lang['number_of_students']; ?>',
                data: <?php echo json_encode($chart_values); ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.5)',
                    'rgba(54, 162, 235, 0.5)',
                    'rgba(255, 206, 86, 0.5)',
                    'rgba(75, 192, 192, 0.5)',
                    'rgba(153, 102, 255, 0.5)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: false // We can hide the legend as the chart is simple
                }
            }
        }
    });
</script>

<?php include 'templates/footer.php'; ?>