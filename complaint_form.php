<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Complaint Form - Rail Madad</title>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #3b82f6, #06b6d4, #8b5cf6);
    background-size: 300% 300%;
    animation: gradientMove 8s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
  }

  @keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  .container {
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.92);
    border-radius: 20px;
    box-shadow: 0px 15px 30px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    width: 90%;
    max-width: 1100px;
  }

  /* ✅ FIXED image section */
  .image-section {
    flex: 1;
    height: 1000px;
    background-image: url('train2.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: block;
    border: box;
    margin: 10px;
    padding: 15px;
  }

  form {
    flex: 1;
    padding: 40px 50px;
    background: rgba(255, 255, 255, 0.95);
  }

  h2 {
    text-align: center;
    color: #1e293b;
    margin-bottom: 20px;
    font-size: 26px;
  }

  .form-group {
    position: relative;
    margin-bottom: 22px;
  }

  label {
    position: absolute;
    left: 15px;
    top: 12px;
    color: #6b7280;
    font-size: 14px;
    pointer-events: none;
    transition: 0.3s ease;
  }

  input, textarea, select {
    width: 100%;
    padding: 14px 14px 14px 15px;
    border: 2px solid #cbd5e1;
    border-radius: 10px;
    font-size: 15px;
    background: transparent;
    outline: none;
    transition: 0.3s ease;
  }

  input:focus, textarea:focus, select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 10px rgba(59, 130, 246, 0.2);
  }

  input:focus + label,
  input:not(:placeholder-shown) + label,
  textarea:focus + label,
  textarea:not(:placeholder-shown) + label {
    top: -9px;
    left: 10px;
    background: white;
    padding: 0 6px;
    font-size: 12px;
    color: #3b82f6;
  }

  textarea {
    resize: none;
    min-height: 80px;
  }

  button {
    background: #2563eb;
    color: white;
    border: none;
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
  }

  button:hover {
    background: #1d4ed8;
  }

  @media (max-width: 850px) {
    .container {
      flex-direction: column;
      width: 95%;
    }
    .image-section {
      display: none;
    }
    form {
      width: 100%;
    }
  }
</style>
</head>
<body>

<div class="container">
  <div class="image-section"></div>

  <form method="POST" action="http://127.0.0.1:5000/submit-complaint" enctype="multipart/form-data">
    <h2>Register Your Complaint</h2>

    <div class="form-group">
      <input type="text" name="train_no" required placeholder=" ">
      <label>Train Number</label>
    </div>

    <div class="form-group">
      <input type="text" name="train_name" required placeholder=" ">
      <label>Train Name</label>
    </div>

    <div class="form-group">
      <input type="text" name="pnr_no" required placeholder=" ">
      <label>PNR Number</label>
    </div>

    <div class="form-group">
      <input type="text" name="mobile" required placeholder=" ">
      <label>Mobile</label>
    </div>

    <div class="form-group">
      <input type="text" name="passenger_name" required placeholder=" ">
      <label>Passenger Name</label>
    </div>

    <div class="form-group">
      <textarea id="complaint_details" name="complaint_details" required placeholder=" "></textarea>
      <label>Complaint Details</label>
    </div>

    <div class="form-group">
      <input type="number" name="user_id" required placeholder=" ">
      <label>User ID</label>
    </div>

    <div class="form-group">
      <select id="category" name="category" required>
        <option value="general">General Team</option>
        <option value="canteen">Canteen Team</option>
        <option value="rpf">RPF Team</option>
        <option value="technician">Technician Team</option>
        <option value="tc">TC Team</option>
      </select>
      <label></label>
    </div>

    <div class="form-group">
      <input type="text" name="title" required placeholder=" ">
      <label>Title</label>
    </div>

    <div class="form-group">
      <textarea name="description" required placeholder=" "></textarea>
      <label>Description</label>
    </div>

    <div class="form-group">
      <input type="file" name="image" accept="image/*">
      <label>Upload Image</label>
    </div>

    <button type="submit">Submit Complaint</button>
  </form>
</div>

<script>
document.getElementById("complaint_details").addEventListener("input", function() {
  let text = this.value.toLowerCase();
  let autoTeam = "general";
  if (text.includes("food") || text.includes("canteen")) autoTeam = "canteen";
  else if (text.includes("ticket") || text.includes("tc")) autoTeam = "tc";
  else if (text.includes("safety") || text.includes("security") || text.includes("rpf")) autoTeam = "rpf";
  else if (text.includes("electric") || text.includes("fan") || text.includes("light")) autoTeam = "technician";
  document.getElementById("category").value = autoTeam;
});
</script>

</body>
</html>