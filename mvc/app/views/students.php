<header class="p-4 pb-0 d-flex justify-content-between align-items-center">
  <h4 class="text-white fw-bold">Students List</h4>
  
  <div class="d-flex gap-2 align-items-center">
      <div class="input-group" style="width: 250px;">
          <span class="input-group-text bg-dark text-secondary border-secondary"><i class="bi bi-search"></i></span>
          <input type="text" id="table-search" class="form-control bg-dark text-light border-secondary" placeholder="Search Name or ID...">
      </div>
      
      <button id="add-row-btn" class="btn btn-primary shadow-button d-flex align-items-center">
        <i class="bi bi-plus-lg me-2"></i> Add Student
      </button>
  </div>
</header>

<main class="p-4">
  <div class="glass-card table-responsive">
    <table class="table table-hover table-dark mb-0 align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Full Name</th>
          <th>Course</th>
          <th>Year</th>
          <th>Address</th>
          <th class="text-center">Action</th>
        </tr>
      </thead>
      <tbody id="tblBody">
        <tr><td colspan="6" class="text-center p-3 text-secondary">Loading data...</td></tr>
      </tbody>
    </table>
  </div>
</main>

<div class="modal fade" id="studentModal" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark border-secondary text-light">
      <div class="modal-header border-secondary">
        <h5 class="modal-title">Student Form</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="studentForm">
          <input type="hidden" id="edit_id">
          <div class="row mb-3">
              <div class="col-md-6"><label>First Name *</label><input type="text" class="form-control bg-dark text-light border-secondary" name="first_name" id="s_first_name" required></div>
              <div class="col-md-6"><label>Middle Name</label><input type="text" class="form-control bg-dark text-light border-secondary" name="middle_name" id="s_middle_name"></div>
          </div>
          <div class="row mb-3">
              <div class="col-md-8"><label>Last Name *</label><input type="text" class="form-control bg-dark text-light border-secondary" name="last_name" id="s_last_name" required></div>
              <div class="col-md-4"><label>Suffix</label><input type="text" class="form-control bg-dark text-light border-secondary" name="suffix" id="s_suffix"></div>
          </div>
          <div class="row mb-3">
              <div class="col-md-6"><label>Course *</label><select class="form-select bg-dark text-light border-secondary" name="course_id" id="s_course" required><option value="">Loading...</option></select></div>
              <div class="col-md-6"><label>Year Level</label><select class="form-select bg-dark text-light border-secondary" name="year_level" id="s_year"><option>1st Year</option><option>2nd Year</option><option>3rd Year</option><option>4th Year</option></select></div>
          </div>
          <div class="row mb-3">
              <div class="col-md-4"><label>Phone</label><input type="text" class="form-control bg-dark text-light border-secondary" name="phone" id="s_phone"></div>
              <div class="col-md-8"><label>Address *</label><input type="text" class="form-control bg-dark text-light border-secondary" name="address" id="s_address" required></div>
          </div>
        </form>
      </div>
      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button id="saveBtn" class="btn btn-primary">Save Student</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const modalEl = document.getElementById('studentModal');
    document.body.appendChild(modalEl); 
    const modal = new bootstrap.Modal(modalEl);
    
    const url = "/mvc/public/ajax/student_ajax.php";
    const courseUrl = "/mvc/public/ajax/course_ajax.php"; 
    let isEditing = false;
    let searchTimer;

    document.getElementById('table-search').addEventListener('input', (e) => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadTable(e.target.value), 300);
    });

    function loadTable(keyword = '') {
        fetch(url + "?search=" + keyword).then(r => r.json()).then(res => {
            const tbody = document.getElementById('tblBody');
            if (!res.data || res.data.length === 0) {
                 tbody.innerHTML = '<tr><td colspan="6" class="text-center p-3 text-secondary">No records found.</td></tr>';
                 return;
            }
            tbody.innerHTML = res.data.map(r => `
                <tr>
                    <td><span class="badge bg-primary">${r.student_id}</span></td>
                    <td class="fw-bold">${r.full_display_name}</td>
                    <td><span class="badge bg-secondary border border-secondary">${r.course_code || 'N/A'}</span></td>
                    <td>${r.year_level}</td>
                    <td class="text-truncate" style="max-width: 150px;">${r.address || ''}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning edit me-1" data-r='${JSON.stringify(r).replace(/'/g, "&#39;")}'><i class="bi bi-pencil-fill"></i></button>
                        <button class="btn btn-sm btn-danger del" data-id="${r.id}"><i class="bi bi-trash-fill"></i></button>
                    </td>
                </tr>`).join('');
        });
    }
    loadTable();

    async function loadCourses() {
        const res = await fetch(courseUrl + "?get_all=1").then(r => r.json());
        const select = document.getElementById('s_course');
        if (res.data) select.innerHTML = '<option value="" disabled selected>Select Course</option>' + res.data.map(c => `<option value="${c.id}">${c.code}</option>`).join('');
    }
    loadCourses();

    document.getElementById('add-row-btn').onclick = () => { isEditing=false; document.getElementById('studentForm').reset(); modal.show(); };
    
    document.getElementById('saveBtn').onclick = async () => {
        const fd = new FormData(document.getElementById('studentForm'));
        fd.append("action", isEditing ? "update" : "create");
        if(isEditing) fd.append("id", document.getElementById('edit_id').value);
        
        const res = await fetch(url, {method:"POST", body:fd}).then(r=>r.json());
        if(res.status === 'success') { modal.hide(); loadTable(); }
        else { alert(res.message || "Error"); }
    };

    document.getElementById('tblBody').onclick = (e) => {
        if(e.target.closest('.del')) {
            if(confirm("Delete?")) {
                const fd=new FormData(); fd.append("action","delete"); fd.append("id", e.target.closest('.del').dataset.id);
                fetch(url, {method:"POST", body:fd}).then(()=>loadTable());
            }
        }
        if(e.target.closest('.edit')) {
            const d = JSON.parse(e.target.closest('.edit').dataset.r);
            isEditing=true; document.getElementById('edit_id').value=d.id;
            document.getElementById('s_first_name').value=d.first_name;
            document.getElementById('s_last_name').value=d.last_name;
            document.getElementById('s_middle_name').value=d.middle_name||'';
            document.getElementById('s_suffix').value=d.suffix||'';
            document.getElementById('s_phone').value=d.phone;
            document.getElementById('s_address').value=d.address;
            document.getElementById('s_year').value=d.year_level;
            document.getElementById('s_course').value=d.course_id;
            modal.show();
        }
    }
});
</script>