<?php
require('include/essentials.php');
adminLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - Settings</title>
<?php require('include/link.php'); ?>

<style>
#dashboard-menu { position: fixed; height: 100%; z-index: 11; }
@media screen and (max-width: 991px){
    #dashboard-menu { height:auto; width:100%; }
    #main-content { margin-top:60px; }
}
</style>
</head>
<body class="bg-light">

<?php require('include/header.php'); ?>

<div class="container-fluid" id="main-content">
<div class="row">
<div class="col-lg-10 ms-auto p-4 overflow-hidden">

<h3 class="mb-4">SETTINGS</h3>

<!-- GENERAL SETTINGS -->
<div class="card shadow border-0 mb-4">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between mb-3">
    <h5 class="card-title m-0">General Settings</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#general-s">
        <i class="bi bi-pencil-square"></i> Edit
    </button>
</div>
<h6 class="fw-bold">Site Title</h6>
<p id="side_title"></p>
<h6 class="fw-bold mt-3">About Us</h6>
<p id="side_about"></p>
</div>
</div>

<!-- SHUTDOWN -->
<div class="card shadow border-0 mb-4">
<div class="card-body">
<h5 class="card-title">Website Shutdown</h5>
<div class="form-check form-switch">
    <input type="checkbox" class="form-check-input" id="shutdown_toggle" onchange="upd_shutdown(this.checked)">
    <label class="form-check-label">Turn OFF / Turn ON</label>
</div>
</div>
</div>

<!-- CONTACT SETTINGS -->
<div class="card shadow border-0 mb-4">
<div class="card-body">
<div class="d-flex align-items-center justify-content-between mb-3">
    <h5 class="card-title m-0">Contact Settings</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#contact-s">
        <i class="bi bi-pencil-square"></i> Edit
    </button>
</div>

<div class="row g-4">

<!-- LEFT -->
<div class="col-md-6">
    <h6 class="fw-bold">Address</h6>
    <p><i class="bi bi-geo-alt-fill me-2"></i><span id="contact_address"></span></p>

    <h6 class="fw-bold mt-3">Google Map</h6>
    <div id="contact_google" class="border rounded p-2" style="height:80px;overflow:hidden;"></div>

    <h6 class="fw-bold mt-3">Phone Numbers</h6>
    <p><i class="bi bi-telephone-fill me-2"></i><span id="contact_phone"></span></p>
    <p><i class="bi bi-telephone-fill me-2"></i><span id="contact_phone2"></span></p>

    <h6 class="fw-bold mt-3">Email</h6>
    <p><i class="bi bi-envelope-fill me-2"></i><span id="contact_email"></span></p>
</div>

<!-- RIGHT -->
<div class="col-md-6">
    <h6 class="fw-bold mt-3">Social Links</h6>
    <p><i class="bi bi-facebook fs-4 me-2"></i><span id="contact_fb"></span></p>
    <p><i class="bi bi-instagram fs-4 me-2"></i><span id="contact_ig"></span></p>
    <p><i class="bi bi-twitter-x fs-4 me-2"></i><span id="contact_tw"></span></p>

    <h6 class="fw-bold mt-4">Live iFrame Map</h6>
    <div id="contact_iframe2"></div>
</div>

</div>
</div>
</div>

<!-- GENERAL MODAL -->
<div class="modal fade" id="general-s" data-bs-backdrop="static">
<div class="modal-dialog">
<form id="general_form" onsubmit="upd_general(event)">
<div class="modal-content">
<div class="modal-header">
<h5>General Settings</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="mb-3">
    <label>Site Title</label>
    <input type="text" id="site_title_inp" class="form-control" required maxlength="100">
</div>
<div class="mb-3">
    <label>About Us</label>
    <textarea id="site_about_inp" class="form-control" rows="6" required maxlength="1000"></textarea>
</div>
</div>
<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button class="btn btn-primary" type="submit">Submit</button>
</div>
</div>
</form>
</div>
</div>

<!-- CONTACT MODAL -->
<div class="modal fade" id="contact-s" data-bs-backdrop="static">
<div class="modal-dialog">
<form id="contact_form" onsubmit="upd_contact(event)">
<div class="modal-content">
<div class="modal-header">
<h5>Contact Settings</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">

<div class="mb-3"><label>Email</label><input type="text" id="contact_email_inp" class="form-control"></div>
<div class="mb-3"><label>Phone 1</label><input type="text" id="contact_phone_inp" class="form-control"></div>
<div class="mb-3"><label>Phone 2</label><input type="text" id="contact_phone2_inp" class="form-control"></div>
<div class="mb-3"><label>Address</label><textarea id="contact_address_inp" rows="2" class="form-control"></textarea></div>

<div class="mb-3"><label>Google Map (short preview)</label><textarea id="contact_google_inp" rows="2" class="form-control"></textarea></div>
<div class="mb-3"><label>iFrame (Live Map Embed Code)</label><textarea id="contact_iframe_inp" rows="2" class="form-control"></textarea></div>

<div class="mb-3"><label>Facebook URL</label><input type="text" id="contact_fb_inp" class="form-control"></div>
<div class="mb-3"><label>Instagram URL</label><input type="text" id="contact_ig_inp" class="form-control"></div>
<div class="mb-3"><label>Twitter URL</label><input type="text" id="contact_tw_inp" class="form-control"></div>

</div>
<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button class="btn btn-primary" type="submit">Submit</button>
</div>
</div>
</form>
</div>
</div>

<!-- MANAGEMENT TEAM SETTINGS -->
<div class="card border-0 shadow mb-4">
  <div class="card-body">

    <div class="d-flex align-items-center justify-content-between mb-3">
      <h5 class="card-title m-0">Management Team</h5>

      <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#team-s">
        <i class="bi bi-plus-square me-1"></i>Add
      </button>
    </div>

    <div class="table-responsive-md" style="height: 350px; overflow-y: scroll;">
      <table class="table table-hover border">
        <thead>
          <tr class="bg-dark text-light">
            <th scope="col">Sr. No</th>
            <th scope="col">Image</th>
            <th scope="col">Name</th>
            <th scope="col" width="30%">Action</th>
          </tr>
        </thead>
        <tbody id="team-table">
          <!-- Data Loaded by AJAX -->
        </tbody>
      </table>
    </div>

  </div>
</div>


<!-- ADD TEAM MODAL -->
<div class="modal fade" id="team-s" data-bs-backdrop="static" data-bs-keyboard="true">
  <div class="modal-dialog">
    <form id="team_form" method="POST" enctype="multipart/form-data" class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add Team Member</h5>
        <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control shadow-none" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Picture</label>
          <input type="file" name="member_picture" id="member_picture_inp" accept=".jpg,.png,.jpeg,.webp" class="form-control shadow-none" required>
        </div>
      </div>

      <div class="modal-footer">
        <button type="reset" data-bs-dismiss="modal" class="btn text-secondary shadow-none">Cancel</button>
        <button type="submit" class="btn btn-dark shadow-none">Submit</button>
      </div>

    </form>
  </div>
</div>


<!-- EDIT TEAM MODAL -->
<div class="modal fade" id="team-edit" data-bs-backdrop="static" data-bs-keyboard="true">
  <div class="modal-dialog">
    <form id="team_edit_form" method="POST" enctype="multipart/form-data" class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Team Member</h5>
        <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <input type="hidden" name="team_id" id="team_id">

        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" id="edit_name" class="form-control shadow-none" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Change Picture (optional)</label>
          <input type="file" name="new_picture" accept=".jpg,.png,.jpeg,.webp" class="form-control shadow-none">
        </div>

      </div>

      <div class="modal-footer">
        <button type="reset" data-bs-dismiss="modal" class="btn text-secondary shadow-none">Cancel</button>
        <button type="submit" class="btn btn-dark shadow-none">Update</button>
      </div>

    </form>
    
<?php echo $_SERVER['DOCUMENT_ROOT'];
 ?>

  </div>
</div>

<?php require('include/scripts.php'); ?>

<script>
let contact_iframe2 = document.getElementById('contact_iframe2');

let defaultMapEmbed = `<iframe class="w-100 rounded" height="300"
src="https://www.google.com/maps?q=India&output=embed"></iframe>`;

// ================= LOAD SETTINGS =================
function get_settings() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST","ajax/settings_crud.php",true);
    xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    xhr.onload = function() {
        try{
            let d = JSON.parse(this.responseText);

            side_title.innerText = d.site_title;
            side_about.innerText = d.site_about;
            shutdown_toggle.checked = (d.shutdown==1);

            site_title_inp.value = d.site_title;
            site_about_inp.value = d.site_about;

            contact_email.innerText = d.contact_email;
            contact_phone.innerText = d.contact_phone;
            contact_phone2.innerText = d.contact_phone2;
            contact_address.innerText = d.contact_address;
            contact_google.innerHTML = d.contact_google || "No map available";

            contact_fb.innerText = d.fb;
            contact_ig.innerText = d.ig;
            contact_tw.innerText = d.tw;

            contact_iframe2.innerHTML = d.iframe || defaultMapEmbed;

            contact_email_inp.value = d.contact_email;
            contact_phone_inp.value = d.contact_phone;
            contact_phone2_inp.value = d.contact_phone2;
            contact_address_inp.value = d.contact_address;
            contact_google_inp.value = d.contact_google;
            contact_iframe_inp.value = d.iframe;
            contact_fb_inp.value = d.fb;
            contact_ig_inp.value = d.ig;
            contact_tw_inp.value = d.tw;

        } catch(e){
            alert("Invalid JSON from server");
        }
    };
    xhr.send("get_general=1");
}

// ================= UPDATE GENERAL =================
function upd_general(e){
    e.preventDefault();

    let data = "upd_general=1"
    +"&site_title="+encodeURIComponent(site_title_inp.value)
    +"&site_about="+encodeURIComponent(site_about_inp.value);

    let xhr = new XMLHttpRequest();
    xhr.open("POST","ajax/settings_crud.php",true);
    xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    xhr.onload = function(){
        if(this.responseText==1){
            alert("General updated!");
            bootstrap.Modal.getInstance(document.getElementById('general-s')).hide();
            get_settings();
        } else alert("Failed");
    };
    xhr.send(data);
}

// ================= UPDATE CONTACT =================
function upd_contact(e){
    e.preventDefault();

    let data = "upd_contact=1"
    +"&contact_email="+encodeURIComponent(contact_email_inp.value)
    +"&contact_phone="+encodeURIComponent(contact_phone_inp.value)
    +"&contact_phone2="+encodeURIComponent(contact_phone2_inp.value)
    +"&contact_address="+encodeURIComponent(contact_address_inp.value)
    +"&contact_google="+encodeURIComponent(contact_google_inp.value)
    +"&iframe="+encodeURIComponent(contact_iframe_inp.value)
    +"&fb="+encodeURIComponent(contact_fb_inp.value)
    +"&ig="+encodeURIComponent(contact_ig_inp.value)
    +"&tw="+encodeURIComponent(contact_tw_inp.value);

    let xhr = new XMLHttpRequest();
    xhr.open("POST","ajax/settings_crud.php",true);
    xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    xhr.onload = function(){
        if(this.responseText==1){
            alert("Contact updated!");
            bootstrap.Modal.getInstance(document.getElementById('contact-s')).hide();
            get_settings();
        } else alert("Failed");
    };
    xhr.send(data);
}

function get_team() {
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/settings_crud.php", true);

  xhr.onload = function() {
    document.getElementById("team-table").innerHTML = this.responseText;
  };

  xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhr.send("get_team=1");
}

window.onload = function() {
  get_team();
};


/* =============================
   ADD TEAM MEMBER
============================= */
document.getElementById("team_form").onsubmit = function(e) {
  e.preventDefault();

  let form = new FormData(this);

  let xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/settings_crud.php", true);

  xhr.onload = function() {
    if (this.responseText == 1) {
      alert("Team Member Added");
      document.getElementById("team_form").reset();
      get_team();
      bootstrap.Modal.getInstance(document.getElementById("team-s")).hide();
    } else {
      alert(this.responseText);
    }
  };

  xhr.send(form);
};


/* =============================
   DELETE TEAM MEMBER
============================= */
function delete_team(id) {
  if (!confirm("Delete Team Member?")) return;

  let xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/settings_crud.php", true);

  xhr.onload = function() {
    if (this.responseText == 1) {
      get_team();
    } else {
      alert("Error deleting");
    }
  };

  xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhr.send("delete_team=" + id);
}


/* =============================
   EDIT TEAM – OPEN MODAL WITH DATA
============================= */
function edit_team(id, name) {

  document.getElementById("team_id").value = id;
  document.getElementById("edit_name").value = name;

  let editModal = new bootstrap.Modal(document.getElementById("team-edit"));
  editModal.show();
}


/* =============================
   UPDATE TEAM MEMBER
============================= */
document.getElementById("team_edit_form").onsubmit = function(e) {
  e.preventDefault();

  let form = new FormData(this);

  let xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/settings_crud.php", true);

  xhr.onload = function() {
    if (this.responseText == 1) {
      alert("Updated Successfully");
      get_team();
      bootstrap.Modal.getInstance(document.getElementById("team-edit")).hide();
    } else {
      alert(this.responseText);
    }
  };

  xhr.send(form);
};

// ================= UPDATE SHUTDOWN =================
function upd_shutdown(state){
    let xhr = new XMLHttpRequest();
    xhr.open("POST","ajax/settings_crud.php");
    xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    xhr.send("upd_shutdown=1&shutdown="+(state?1:0));
}

window.onload = get_settings;
</script>

</body>
</html>