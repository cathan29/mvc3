(function () {
  // IMPORTANT: Fixed Path
  const ajaxUrl = "/mvc/public/ajax/curriculum_ajax.php";
  
  const $ = (q) => document.querySelector(q);
  const tbody = () => $("#data-table tbody");
  const modalEl = document.getElementById("currModal");
  if (!modalEl) return;
  const modal = new bootstrap.Modal(modalEl);

  function fetchInfo() {
    fetch(ajaxUrl).then(r=>r.json()).then(res => {
        tbody().innerHTML = res.data.map(r => `
            <tr><td>${r.name}</td><td>${r.course_code}</td><td>${r.year_level}</td>
            <td><button class="btn btn-sm btn-danger-subtle del" data-id="${r.id}">Del</button></td></tr>`).join('');
    });
  }
  $("#add-row-btn").onclick = () => { $("#currForm").reset(); modal.show(); };
  $("#saveCurr").onclick = async () => {
    const fd = new FormData($("#currForm"));
    fd.append("action", "create");
    await fetch(ajaxUrl, {method:"POST", body:fd});
    modal.hide(); fetchInfo();
  };
  tbody().addEventListener("click", e => {
    if(e.target.closest(".del")) {
        if(confirm("Delete?")) {
            const fd=new FormData(); fd.append("action","delete"); fd.append("id",e.target.closest(".del").dataset.id);
            fetch(ajaxUrl,{method:"POST",body:fd}).then(()=>fetchInfo());
        }
    }
  });
  fetchInfo();
})();