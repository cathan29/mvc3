(function () {
  // IMPORTANT: Fixed Path
  const ajaxUrl = "/mvc/public/ajax/course_ajax.php";
  
  const $ = (q) => document.querySelector(q);
  const tbody = () => $("#data-table tbody");
  const modalEl = document.getElementById("courseModal");
  if (!modalEl) return;
  const modal = new bootstrap.Modal(modalEl);
  let state = { editId: null };

  function fetchInfo() {
    fetch(ajaxUrl).then(r=>r.json()).then(res => {
        tbody().innerHTML = res.data.map(r => `
            <tr><td>${r.code}</td><td>${r.description}</td><td>${r.department}</td>
            <td><button class="btn btn-sm btn-warning-subtle edit" data-row='${JSON.stringify(r)}'>Edit</button>
            <button class="btn btn-sm btn-danger-subtle del" data-id="${r.id}">Del</button></td></tr>`).join('');
    });
  }
  $("#add-row-btn").onclick = () => { state.editId=null; $("#courseForm").reset(); modal.show(); };
  $("#saveCourse").onclick = async () => {
    const fd = new FormData($("#courseForm"));
    fd.append("action", state.editId ? "update" : "create");
    if(state.editId) fd.append("id", state.editId);
    await fetch(ajaxUrl, {method:"POST", body:fd});
    modal.hide(); fetchInfo();
  };
  tbody().addEventListener("click", e => {
    if(e.target.closest(".edit")) {
        const d = JSON.parse(e.target.closest(".edit").dataset.row);
        state.editId=d.id; $("#c_code").value=d.code; $("#c_desc").value=d.description; $("#c_dept").value=d.department; modal.show();
    }
    if(e.target.closest(".del")) {
        if(confirm("Delete?")) {
             const fd=new FormData(); fd.append("action","delete"); fd.append("id",e.target.closest(".del").dataset.id);
             fetch(ajaxUrl,{method:"POST",body:fd}).then(()=>fetchInfo());
        }
    }
  });
  fetchInfo();
})();