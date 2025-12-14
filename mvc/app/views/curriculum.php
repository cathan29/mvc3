<header class="p-4 pb-0 d-flex justify-content-between align-items-center">
  <h4 class="text-white fw-bold">Curriculum Setup</h4>
  <button id="add-row-btn" class="btn btn-primary shadow-button">
    <i class="bi bi-plus-lg me-1"></i> Add Subject
  </button>
</header>

<main class="p-4">
  <div class="glass-card table-responsive">
    <table class="table table-hover table-dark mb-0 align-middle">
      <thead>
        <tr>
          <th>Subject Name</th>
          <th>Course</th>
          <th>Level / Sem</th>
          <th>Status</th>
          <th class="text-center">Action</th>
        </tr>
      </thead>
      <tbody id="tblBody">
        <tr><td colspan="5" class="text-center p-3">Loading data...</td></tr>
      </tbody>
    </table>
  </div>
</main>

<div class="modal fade" id="currModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark border-secondary text-light">
      <div class="modal-header border-secondary">
        <h5 class="modal-title">Curriculum Form</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="currForm">
          <input type="hidden" id="edit_id">

          <div class="row mb-3">
              <div class="col-md-6">
                <label>Subject Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control bg-dark text-light border-secondary" name="name" id="c_name" placeholder="e.g. Programming 1" required>
              </div>
              <div class="col-md-6">
                <label>Course <span class="text-danger">*</span></label>
                <select class="form-select bg-dark text-light border-secondary" name="course_id" id="c_course" required>
                    <option value="" disabled selected>Loading Courses...</option>
                </select>
              </div>
          </div>

          <div class="row mb-3">
              <div class="col-md-6">
                <label>Year Level</label>
                <select class="form-select bg-dark text-light border-secondary" name="year_level" id="c_year">
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>
              </div>
              <div class="col-md-6">
                <label>Semester</label>
                <select class="form-select bg-dark text-light border-secondary" name="semester" id="c_sem">
                    <option value="1st Sem">1st Sem</option>
                    <option value="2nd Sem">2nd Sem</option>
                    <option value="Summer">Summer</option>
                </select>
              </div>
          </div>

          <div class="row mb-3">
              <div class="col-md-8">
                <label>Description</label>
                <input type="text" class="form-control bg-dark text-light border-secondary" name="description" id="c_desc" placeholder="Subject Description">
              </div>
              <div class="col-md-4">
                <label>Status</label>
                <select class="form-select bg-dark text-light border-secondary" name="status" id="c_status">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
              </div>
          </div>

        </form>
      </div>
      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="saveBtn" class="btn btn-primary">Save Subject</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    // FIX: Move modal to body
    const modalEl = document.getElementById('currModal');
    document.body.appendChild(modalEl);
    
    const url = "/mvc/public/ajax/curriculum_ajax.php";
    const modal = new bootstrap.Modal(modalEl);
    let isEditing = false;

    // 1. Load Courses Dropdown
    async function loadCourses() {
        try {
            const res = await fetch(url + "?get_courses=1").then(r => r.json());
            const select = document.getElementById('c_course');
            if (res.data && res.data.length > 0) {
                select.innerHTML = '<option value="" disabled selected>Select Course</option>' + 
                res.data.map(c => `<option value="${c.id}">${c.code} - ${c.description}</option>`).join('');
            } else {
                select.innerHTML = '<option value="" disabled>No Courses Found</option>';
            }
        } catch (e) { console.error(e); }
    }
    loadCourses();

    // 2. Load Table
    function loadTable() {
        fetch(url).then(r => r.json()).then(res => {
            if (!res.data) return;
            document.getElementById('tblBody').innerHTML = res.data.map(r => `
                <tr>
                    <td class="fw-bold text-white">${r.name}</td>
                    <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary">${r.course_code}</span></td>
                    <td>${r.year_level} - ${r.semester}</td>
                    <td>
                        <span class="badge ${r.status === 'Active' ? 'bg-success' : 'bg-secondary'}">${r.status}</span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning edit" data-r='${JSON.stringify(r)}'>Edit</button>
                        <button class="btn btn-sm btn-danger del" data-id="${r.id}">Del</button>
                    </td>
                </tr>`).join('');
        });
    }
    loadTable();

    // 3. Add Button
    document.getElementById('add-row-btn').onclick = () => { 
        isEditing = false; 
        document.getElementById('currForm').reset(); 
        document.querySelector('.modal-title').innerText = "Add New Subject";
        loadCourses();
        modal.show(); 
    };

    // 4. Save Button
    document.getElementById('saveBtn').onclick = async () => {
        const btn = document.getElementById('saveBtn');
        if (!document.getElementById('c_name').value || !document.getElementById('c_course').value) {
            alert("Please fill in required fields.");
            return;
        }

        btn.disabled = true; btn.innerText = "Saving...";
        
        const fd = new FormData(document.getElementById('currForm'));
        fd.append("action", isEditing ? "update" : "create");
        if (isEditing) fd.append("id", document.getElementById('edit_id').value);
        
        try {
            const res = await fetch(url, {method: "POST", body: fd}).then(r => r.json());
            if (res.status === 'success') {
                alert("Success!");
                modal.hide(); 
                loadTable();
            } else {
                alert("Error: " + JSON.stringify(res.errors || res.message));
            }
        } catch (e) { alert("Network Error"); } 
        finally { btn.disabled = false; btn.innerText = "Save Subject"; }
    };

    // 5. Edit & Delete
    document.getElementById('tblBody').onclick = (e) => {
        if (e.target.classList.contains('del') && confirm("Delete?")) {
            const fd = new FormData(); fd.append("action", "delete"); fd.append("id", e.target.dataset.id);
            fetch(url, {method: "POST", body: fd}).then(() => loadTable());
        }
        if (e.target.classList.contains('edit')) {
            const d = JSON.parse(e.target.dataset.r);
            isEditing = true; 
            document.getElementById('edit_id').value = d.id;
            
            document.getElementById('c_name').value = d.name;
            document.getElementById('c_desc').value = d.description;
            document.getElementById('c_year').value = d.year_level;
            document.getElementById('c_sem').value = d.semester;
            document.getElementById('c_status').value = d.status;

            loadCourses().then(() => {
                document.getElementById('c_course').value = d.course_id; 
                document.querySelector('.modal-title').innerText = "Edit Subject";
                modal.show();
            });
        }
    }
});
</script>