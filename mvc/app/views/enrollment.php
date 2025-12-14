<header class="p-4 pb-0">
  <h4 class="text-white fw-bold">Enrollment Module</h4>
</header>

<main class="p-4">
  
  <ul class="nav nav-pills mb-4" id="pills-tab">
    <li class="nav-item">
      <button class="nav-link active fw-bold" id="tab-form" data-bs-toggle="pill" data-bs-target="#content-form">
        <i class="bi bi-pencil-square me-2"></i> Enrollment Form
      </button>
    </li>
    <li class="nav-item ms-2">
      <button class="nav-link fw-bold" id="tab-list" data-bs-toggle="pill" data-bs-target="#content-list">
        <i class="bi bi-list-ul me-2"></i> Enrolled Masterlist
      </button>
    </li>
  </ul>

  <div class="tab-content" id="pills-tabContent">
    
    <div class="tab-pane fade show active" id="content-form">
      <div class="row">
        <div class="col-md-4">
          <div class="glass-card p-4 h-100">
            <h6 class="text-secondary text-uppercase fw-bold mb-3">Step 1: Find Student</h6>
            
            <div class="mb-3 position-relative">
                <label class="form-label small text-muted">Search by Name or ID</label>
                <div class="input-group">
                    <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" id="e_search" class="form-control border-start-0 ps-0" placeholder="Type to search..." autocomplete="off">
                </div>
                <div id="search-results" class="list-group position-absolute w-100 shadow-sm mt-1" style="z-index: 1000; display: none; max-height: 300px; overflow-y: auto;"></div>
            </div>

            <div id="student-details" class="d-none animate-fade">
                <div class="p-3 bg-light rounded border mb-3 text-center">
                    <input type="hidden" id="selected_student_id">
                    
                    <h5 class="fw-bold text-dark mb-1" id="d_name">---</h5>
                    <small class="text-muted d-block" id="d_id">---</small>
                    <span class="badge bg-primary mt-2" id="d_course">---</span>
                </div>

                <div class="row mb-2">
                    <div class="col-6">
                         <label class="small text-muted">School Year</label>
                         <input type="text" id="e_sy" class="form-control" value="2025-2026">
                    </div>
                    <div class="col-6">
                        <label class="small text-muted">Semester</label>
                        <select id="e_sem" class="form-select">
                            <option>1st Sem</option><option>2nd Sem</option><option>Summer</option>
                        </select>
                    </div>
                </div>

                <button id="btn-load-subjects" class="btn btn-primary w-100 shadow-button mb-2">
                    Load Subjects <i class="bi bi-arrow-right ms-1"></i>
                </button>
                
                <button id="btn-clear" class="btn btn-sm btn-outline-secondary w-100">
                    Change Student
                </button>
            </div>
          </div>
        </div>
        
        <div class="col-md-8">
          <div class="glass-card p-0 h-100 d-flex flex-column">
            <div class="p-4 border-bottom">
                <h6 class="text-secondary text-uppercase fw-bold mb-0">Step 2: Subject Checklist</h6>
            </div>
            <div class="p-0 flex-grow-1 overflow-auto" style="max-height: 600px;">
                <form id="enrollmentForm">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th width="50" class="ps-4"><input type="checkbox" id="check-all" class="form-check-input cursor-pointer"></th>
                                <th>Subject Code</th>
                                <th>Description</th>
                                <th class="text-center">Units</th>
                            </tr>
                        </thead>
                        <tbody id="subject-list">
                            <tr><td colspan="4" class="text-center text-muted py-5">Please select a student and load subjects first.</td></tr>
                        </tbody>
                    </table>
                </form>
            </div>
            <div class="p-3 border-top text-end bg-light">
                <button id="btn-enroll" class="btn btn-success px-4 shadow-button" disabled>
                    <i class="bi bi-check-circle-fill me-2"></i> Confirm Enrollment
                </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="content-list">
      <div class="glass-card">
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <h5 class="fw-bold text-dark mb-0">Enrolled Students Masterlist</h5>
            
            <div class="input-group" style="width: 300px;">
                <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" id="masterlist-search" class="form-control border-start-0 ps-0" placeholder="Search enrolled students...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Student ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year Level</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="enrolled-body">
                    <tr><td colspan="5" class="text-center p-4 text-muted">Loading list...</td></tr>
                </tbody>
            </table>
        </div>
      </div>
    </div>

  </div>
</main>

<div class="modal fade" id="viewSubjectsModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Enrolled Subjects</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Subject</th>
                        <th>Description</th>
                        <th class="text-center">SY / Sem</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody id="modal-subjects-body">
                    </tbody>
            </table>
        </div>
      </div>
      <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const viewModalEl = document.getElementById('viewSubjectsModal');
    document.body.appendChild(viewModalEl);
    const viewModal = new bootstrap.Modal(viewModalEl);

    const url = "/mvc/public/ajax/enrollment_ajax.php";
    let currentStudent = null;
    let debounceTimer;

    // --- TAB 1: SEARCH & FORM ---

    const searchInput = document.getElementById('e_search');
    const resultsBox = document.getElementById('search-results');

    // 1. Type-to-Search Student
    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value.trim();
        if(query.length < 1) { 
            resultsBox.style.display = 'none'; 
            return; 
        }

        debounceTimer = setTimeout(async () => {
            const res = await fetch(`${url}?search_student=1&keyword=${query}`).then(r=>r.json());
            
            if(res.data && res.data.length > 0) {
                resultsBox.innerHTML = res.data.map(s => `
                    <button type="button" class="list-group-item list-group-item-action select-student-btn px-3 py-2" 
                        data-id="${s.id}">
                        <div class="fw-bold text-dark">${s.fullname}</div>
                        <small class="text-muted">${s.student_id}</small>
                    </button>
                `).join('');
                resultsBox.style.display = 'block';
            } else {
                resultsBox.innerHTML = '<div class="list-group-item text-muted py-2">No student found.</div>';
                resultsBox.style.display = 'block';
            }
        }, 300);
    });

    // Hide results when clicking outside
    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
            resultsBox.style.display = 'none';
        }
    });

    // 2. Select Student
    resultsBox.addEventListener('click', async (e) => {
        const btn = e.target.closest('.select-student-btn');
        if(!btn) return;

        const id = btn.dataset.id;
        resultsBox.style.display = 'none';
        searchInput.closest('.mb-3').classList.add('d-none'); // Hide search bar
        
        const s = await fetch(`${url}?get_student=1&student_id=${id}`).then(r=>r.json());
        if(s.status === 'success') {
            currentStudent = s.data;
            document.getElementById('d_name').innerText = currentStudent.fullname;
            document.getElementById('d_id').innerText = currentStudent.student_id;
            document.getElementById('d_course').innerText = currentStudent.course_code + ' - ' + currentStudent.year_level; 
            document.getElementById('student-details').classList.remove('d-none');
        }
    });

    // 3. Clear Selection
    document.getElementById('btn-clear').onclick = () => {
        currentStudent = null;
        document.getElementById('student-details').classList.add('d-none');
        searchInput.closest('.mb-3').classList.remove('d-none');
        searchInput.value = '';
        searchInput.focus();
        document.getElementById('subject-list').innerHTML = '<tr><td colspan="4" class="text-center text-muted py-5">Please select a student and load subjects first.</td></tr>';
        document.getElementById('btn-enroll').disabled = true;
    };

    // 4. Load Subjects
    document.getElementById('btn-load-subjects').onclick = async () => {
        if(!currentStudent) return;
        
        const btn = document.getElementById('btn-load-subjects');
        btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';

        const sy = document.getElementById('e_sy').value;
        const sem = document.getElementById('e_sem').value;
        
        const params = `get_subjects=1&course_id=${currentStudent.course_id}&year=${currentStudent.year_level}&sem=${sem}`;
        const sub = await fetch(`${url}?${params}`).then(r=>r.json());
        const tbody = document.getElementById('subject-list');
        
        if(sub.data && sub.data.length > 0) {
            tbody.innerHTML = sub.data.map(sb => `
                <tr>
                    <td class="ps-4"><input type="checkbox" name="subjects[]" value="${sb.id}" class="form-check-input subject-check cursor-pointer" checked></td>
                    <td class="fw-bold text-primary">${sb.name}</td>
                    <td class="text-secondary">${sb.description || ''}</td>
                    <td class="text-center"><span class="badge bg-light text-dark border">${sb.units || 3}</span></td>
                </tr>`).join('');
            document.getElementById('btn-enroll').disabled = false;
        } else {
            tbody.innerHTML = `<tr><td colspan="4" class="text-center py-5 text-muted">No curriculum subjects found for this Year & Semester.</td></tr>`;
            document.getElementById('btn-enroll').disabled = true;
        }
        btn.disabled = false; btn.innerHTML = 'Load Subjects <i class="bi bi-arrow-right ms-1"></i>';
    };

    // 5. Check All
    document.getElementById('check-all').onclick = (e) => {
        document.querySelectorAll('.subject-check').forEach(c => c.checked = e.target.checked);
    };

    // 6. Enroll Submit
    document.getElementById('btn-enroll').onclick = async () => {
        const checked = document.querySelectorAll('.subject-check:checked').length;
        if(checked === 0) { alert("Please select at least one subject."); return; }
        if(!confirm(`Are you sure you want to enroll ${checked} subjects?`)) return;
        
        const btn = document.getElementById('btn-enroll');
        btn.disabled = true; btn.innerText = "Processing...";
        
        const fd = new FormData(document.getElementById('enrollmentForm'));
        fd.append("student_id", currentStudent.id);
        fd.append("school_year", document.getElementById('e_sy').value);
        fd.append("semester", document.getElementById('e_sem').value);

        try {
            const res = await fetch(url, {method: "POST", body: fd}).then(r=>r.json());
            if(res.status === 'success') {
                alert("Enrollment Successful!");
                location.reload(); 
            } else {
                alert(res.message);
                btn.disabled = false; btn.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i> Confirm Enrollment';
            }
        } catch(e) { alert("System Error: Unable to enroll."); btn.disabled = false; }
    };


    // --- TAB 2: MASTERLIST & SEARCH ---

    // 7. Load & Search Masterlist
    document.getElementById('tab-list').addEventListener('click', () => loadMasterlist());
    document.getElementById('masterlist-search').addEventListener('input', (e) => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => loadMasterlist(e.target.value), 300);
    });

    async function loadMasterlist(keyword = '') {
        const tbody = document.getElementById('enrolled-body');
        
        const res = await fetch(`${url}?search_masterlist=1&keyword=${keyword}`).then(r=>r.json());
        if(res.data && res.data.length > 0) {
            tbody.innerHTML = res.data.map(r => `
                <tr>
                    <td class="ps-4"><span class="badge bg-dark">${r.student_id}</span></td>
                    <td class="fw-bold text-dark">${r.fullname}</td>
                    <td><span class="badge bg-light text-dark border">${r.course_code}</span></td>
                    <td class="text-muted">${r.year_level}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-light border text-primary view-subs" data-id="${r.id}" title="View Subjects">
                            <i class="bi bi-eye-fill"></i> View
                        </button>
                    </td>
                </tr>`).join('');
        } else {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center p-5 text-muted">No enrolled students found matching your search.</td></tr>';
        }
    }

    // 8. View Subjects Modal
    document.getElementById('enrolled-body').addEventListener('click', async (e) => {
        if(e.target.closest('.view-subs')) {
            const sid = e.target.closest('.view-subs').dataset.id;
            const mb = document.getElementById('modal-subjects-body');
            mb.innerHTML = '<tr><td colspan="4" class="text-center p-4 text-muted">Loading subjects...</td></tr>';
            viewModal.show();

            const res = await fetch(`${url}?get_student_subjects=1&student_id=${sid}`).then(r=>r.json());
            if(res.data && res.data.length > 0) {
                mb.innerHTML = res.data.map(s => `
                    <tr>
                        <td class="ps-4 fw-bold text-primary">${s.name}</td>
                        <td>${s.description || '-'}</td>
                        <td class="text-center small text-muted">${s.school_year}<br>${s.semester}</td>
                        <td class="text-center"><span class="badge bg-success bg-opacity-75">${s.status}</span></td>
                    </tr>`).join('');
            } else {
                 mb.innerHTML = '<tr><td colspan="4" class="text-center p-4 text-muted">No enrolled subjects found for this student.</td></tr>';
            }
        }
    });

});
</script>