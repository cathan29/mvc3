(function () {
  // IMPORTANT: Fixed Path
  const ajaxUrl = "/mvc/public/ajax/student_ajax.php";
  
  const $ = (q) => document.querySelector(q);
  const tbody = () => $("#data-table tbody");
  const modalEl = document.getElementById("studentModal");
  if (!modalEl) return;
  const modal = new bootstrap.Modal(modalEl);
  let state = { search: "", page: 1, perPage: 10, sort: "id", dir: "DESC", editId: null };

  function fetchInfo() {
    fetch(`${ajaxUrl}?search=${state.search}&page=${state.page}`)
      .then(r => r.json())
      .then(res => {
        tbody().innerHTML = res.data.map(r => `
          <tr>
            <td>${r.student_id}</td><td>${r.fullname}</td><td>${r.phone}</td><td>${r.course_code}</td>
            <td><button class="btn btn-sm btn-warning-subtle edit" data-row='${JSON.stringify(r)}'>Edit</button>
            <button class="btn btn-sm btn-danger-subtle del" data-id="${r.id}">Del</button></td>
          </tr>`).join('');
      });
  }

  $("#add-row-btn").onclick = () => { state.editId=null; $("#studentForm").reset(); modal.show(); };
  $("#saveStudent").onclick = async () => {
    const fd = new FormData($("#studentForm"));
    fd.append("action", state.editId ? "update" : "create");
    if(state.editId) fd.append("id", state.editId);
    await fetch(ajaxUrl, {method:"POST", body:fd});
    modal.hide(); fetchInfo();
  };
  tbody().addEventListener("click", e => {
    if(e.target.closest(".edit")) {
       const d = JSON.parse(e.target.closest(".edit").dataset.row);
       state.editId=d.id; $("#student_code").value=d.student_id; $("#student_name").value=d.fullname;
       $("#student_phone").value=d.phone; $("#student_course").value=d.course_code; modal.show();
    }
    if(e.target.closest(".del")) {
       if(confirm("Delete?")) {
         const fd = new FormData(); fd.append("action", "delete"); fd.append("id", e.target.closest(".del").dataset.id);
         fetch(ajaxUrl, {method:"POST", body:fd}).then(()=>fetchInfo());
       }
    }
  });
  fetchInfo();
})();