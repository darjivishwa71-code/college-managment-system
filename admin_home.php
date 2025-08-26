<!-- admin_home.php -->
<div class="dashboard-wrapper">
  <div class="dashboard-overlay"></div>
  <div class="dashboard-welcome">
    
  </div>
</div>

<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
  }

  body {
    background: url('admin home page photo.jpg') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    position: relative;
    overflow: hidden;
  }

  .dashboard-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    padding: 20px;
    position: relative;
    z-index: 2;
  }

  .dashboard-overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to bottom right, rgba(0, 0, 0, 0.4), rgba(15, 15, 15, 0.6));
    z-index: 1;
  }

  

  

  .dashboard-welcome p {
    font-size: 18px;
    color: #ffffff;
    text-shadow: 1px 1px 4px #000;
    margin-bottom: 30px;
  }

  .dashboard-btn {
    background: linear-gradient(135deg, #00ffc3, #00bfa6);
    color: black;
    text-decoration: none;
    padding: 12px 28px;
    border-radius: 30px;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 0 10px #00ffc3;
  }

  .dashboard-btn:hover {
    background: #00ffc3;
    color: #000;
    box-shadow: 0 0 20px #00ffc3;
  }

  @keyframes glowText {
    from {
      text-shadow: 0 0 10px #00ffc3;
    }
    to {
      text-shadow: 0 0 20px #00ffc3, 0 0 30px #00ffc3;
    }
  }

  @media (max-width: 768px) {
    .dashboard-welcome {
      padding: 30px 20px;
    }

    .dashboard-welcome h2 {
      font-size: 28px;
    }

    .dashboard-welcome p {
      font-size: 16px;
    }

    .dashboard-btn {
      padding: 10px 20px;
      font-size: 14px;
    }
  }
</style>
