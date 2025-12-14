<header class="p-4 pb-0">
  <h4 class="text-white fw-bold">Dashboard Overview</h4>
  <p class="text-secondary small">Welcome back, Admin!</p>
</header>

<main class="p-4">
  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="glass-card p-4 position-relative overflow-hidden border-0" style="background: linear-gradient(135deg, rgba(13,110,253,0.1), rgba(13,110,253,0.05)); border-left: 4px solid #0d6efd !important;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="text-secondary text-uppercase small fw-bold mb-1">Total Students</h6>
                <h2 class="text-white fw-bold mb-0" id="count-students">0</h2>
            </div>
            <div class="icon-box bg-primary bg-opacity-25 text-primary rounded-circle p-3">
                <i class="bi bi-people-fill fs-4"></i>
            </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="glass-card p-4 position-relative overflow-hidden border-0" style="background: linear-gradient(135deg, rgba(25,135,84,0.1), rgba(25,135,84,0.05)); border-left: 4px solid #198754 !important;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="text-secondary text-uppercase small fw-bold mb-1">Active Courses</h6>
                <h2 class="text-white fw-bold mb-0" id="count-courses">0</h2>
            </div>
            <div class="icon-box bg-success bg-opacity-25 text-success rounded-circle p-3">
                <i class="bi bi-journal-bookmark-fill fs-4"></i>
            </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="glass-card p-4 position-relative overflow-hidden border-0" style="background: linear-gradient(135deg, rgba(220,53,69,0.1), rgba(220,53,69,0.05)); border-left: 4px solid #dc3545 !important;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="text-secondary text-uppercase small fw-bold mb-1">Curriculums</h6>
                <h2 class="text-white fw-bold mb-0" id="count-curriculums">0</h2>
            </div>
            <div class="icon-box bg-danger bg-opacity-25 text-danger rounded-circle p-3">
                <i class="bi bi-diagram-3-fill fs-4"></i>
            </div>
        </div>
      </div>
    </div>
  </div>

  <div class="glass-card">
    <div class="p-3 border-bottom border-secondary d-flex justify-content-between align-items-center">
        <h6 class="text-white fw-bold mb-0"><i class="bi bi-clock-history me-2"></i> Recently Added Students</h6>
        <a href="?view=students" class="btn btn-sm btn-outline-light">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Name</th>
                    <th>ID</th>
                    <th>Course</th>
                    <th>Year</th>
                </tr>
            </thead>
            <tbody id="recent-table">
                <tr><td colspan="4" class="text-center p-4 text-secondary">Loading data...</td></tr>
            </tbody>
        </table>
    </div>
  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    fetch('/mvc/public/ajax/dashboard_ajax.php')
        .then(r => r.json())
        .then(res => {
            if(res.status === 'success') {
                // Animate Numbers
                document.getElementById('count-students').innerText = res.counts.students;
                document.getElementById('count-courses').innerText = res.counts.courses;
                document.getElementById('count-curriculums').innerText = res.counts.curriculums;

                // Populate Table
                const tbody = document.getElementById('recent-table');
                if(res.recent.length > 0) {
                    tbody.innerHTML = res.recent.map(s => `
                        <tr>
                            <td class="ps-4 fw-bold text-white">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-secondary d-flex justify-content-center align-items-center" style="width:30px;height:30px;font-size:12px;">
                                        ${s.fullname.charAt(0)}
                                    </div>
                                    ${s.fullname}
                                </div>
                            </td>
                            <td><span class="badge bg-dark border border-secondary text-secondary">${s.student_id}</span></td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary">${s.course_code}</span></td>
                            <td class="text-secondary small">${s.year_level}</td>
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = `<tr><td colspan="4" class="text-center p-4 text-secondary">No recent students found.</td></tr>`;
                }
            }
        })
        .catch(err => console.error(err));
});
</script>