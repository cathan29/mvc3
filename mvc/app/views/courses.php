<header class="p-4 pb-0 d-flex justify-content-between align-items-center">
  <h4 class="text-white fw-bold">Courses Management</h4>
  
  <div class="d-flex gap-2 align-items-center">
      <div class="input-group" style="width: 250px;">
        <span class="input-group-text bg-dark text-secondary border-secondary"><i class="bi bi-search"></i></span>
        <input type="text" id="course-search" class="form-control bg-dark text-light border-secondary" placeholder="Search Course Code...">
      </div>

      <button id="add-row-btn" class="btn btn-primary shadow-button d-flex align-items-center">
        <i class="bi bi-plus-lg me-2"></i> Add Course
      </button>
  </div>
</header>

<main class="p-4">
  <div class="glass-card table-responsive">
    <table class="table table-hover table-dark mb-0 align-middle">
      <thead>
        <tr>
            <th>Code</th>
            <th>Description</th>
            <th>Department</th>
            <th class="text-center">Action</th>
        </tr>
      </thead>
      <tbody id="tblBody">
        <tr><td colspan="4" class="text-center p-3 text-secondary">Loading courses...</td></tr>
      </tbody>
    </table>
  </div>
</main>

<div class="modal fade" id="courseModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark border-secondary text-light">
      <div class="modal-header border-secondary">
        <h5 class="modal-title">Course Form</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="courseForm">
          <input type="hidden" id="edit_id">
          <div class="mb-3">
            <label>Course Code <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-dark text-light border-secondary" name="code" id="c_code" required placeholder="e.g., BSIT">
          </div>
          <div class="mb-3">
            <label>Description <span class="text-danger">*</span></label>
            <input type="text" class="form-control bg-dark text-light border-secondary" name="description" id="c_desc" required placeholder="e.g., Bachelor of Science in Information Technology">
          </div>
          <div class="mb-3">
            <label>Department <span class="text-danger">*</span></label>
            <select class="form-select bg-dark text-light border-secondary" name="department_id" id="c_dept" required>
                <option value="">Loading departments...</option>
            </select>
          </div>
        </form>
      </div>
      <div class="modal-footer border-secondary">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button id="saveBtn" class="btn btn-primary">Save Course</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    // Fix Modal
    const modalEl = document.getElementById('courseModal'); document.body.appendChild(modalEl);
    const modal = new bootstrap.Modal(modalEl);
    
    const url = "/mvc/public/ajax/course_ajax.php";
    let isEditing = false, searchTimer;

    // SEARCH LOGIC
    document.getElementById('course-search').addEventListener('input', (e) => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadTable(e.target.value), 300);
    });

    // LOAD TABLE
    function loadTable(keyword='') {
        fetch(url + "?search=" + keyword).then(r=>r.json()).then(res => {
            const tbody = document.getElementById('tblBody');
            if(!res.data || res.data.length===0) { 
                tbody.innerHTML='<tr><td colspan="4" class="text-center p-4 text-secondary fst-italic">No courses found matching your search.</td></tr>'; 
                return; 
            }
            tbody.innerHTML = res.data.map(r => `
                <tr>
                    <td><span class="badge bg-primary text-white border border-primary px-3 py-2">${r.code}</span></td>
                    <td class="fw-bold">${r.description}</td>
                    <td><span class="badge bg-secondary text-light">${r.dept_code || 'N/A'}</span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning edit me-1" data-r='${JSON.stringify(r)}'><i class="bi bi-pencil-fill"></i></button>
                        <button class="btn btn-sm btn-danger del" data-id="${r.id}"><i class="bi bi-trash-fill"></i></button>
                    </td>
                </tr>`).join('');
        });
    }
    loadTable();

    // LOAD DEPTS
    const depts = await fetch(url + "?get_depts=1").then(r=>r.json());
    if(depts.data) {
        document.getElementById('c_dept').innerHTML = '<option value="" disabled selected>Select Department</option>' + 
        depts.data.map(d=>`<option value="${d.id}">${d.name}</option>`).join('');
    }

    // CRUD EVENTS
    document.getElementById('add-row-btn').onclick = () => { 
        isEditing=false; document.getElementById('courseForm').reset(); 
        document.querySelector('.modal-title').innerText = "Add New Course";
        modal.show(); 
    };

    document.getElementById('saveBtn').onclick = async () => {
        const fd = new FormData(document.getElementById('courseForm'));
        fd.append("action", isEditing ? "update" : "create");
        if(isEditing) fd.append("id", document.getElementById('edit_id').value);
        
        const res = await fetch(url, {method:"POST", body:fd}).then(r=>r.json());
        if(res.status==='success'){ modal.hide(); loadTable(); } else { alert(res.message); }
    };

    document.getElementById('tblBody').onclick = (e) => {
        if(e.target.closest('.del')) {
            if(confirm("Are you sure you want to delete this course?")) {
                const fd=new FormData(); fd.append("action","delete"); fd.append("id", e.target.closest('.del').dataset.id);
                fetch(url, {method:"POST", body:fd}).then(()=>loadTable());
            }
        }
        if(e.target.closest('.edit')) {
            const d = JSON.parse(e.target.closest('.edit').dataset.r);
            isEditing=true; 
            document.querySelector('.modal-title').innerText = "Edit Course";
            document.getElementById('edit_id').value=d.id;
            document.getElementById('c_code').value=d.code;
            document.getElementById('c_desc').value=d.description;
            document.getElementById('c_dept').value=d.department_id;
            modal.show();
        }
    }
});
</script>