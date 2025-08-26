<!-- topbar.php -->
<div class="topbar">
  <div class="logo">
    <i class="fas fa-school"></i> VAM Admin Panel
  </div>
  <div class="topbar-right">
    <span><i class="fas fa-user-shield"></i> Admin</span>
    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</div>

<style>
.topbar {
  width: 100%;
  background-color: #0f2027;
  color: #00ffc3;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 30px;
  box-shadow: 0 2px 10px rgba(0, 255, 195, 0.15);
  position: sticky;
  top: 0;
  z-index: 999;
}

.topbar .logo {
  font-size: 20px;
  font-weight: bold;
}

.topbar-right {
  display: flex;
  align-items: center;
  gap: 20px;
}

.logout-btn {
  background: #00ffc3;
  color: #000;
  padding: 8px 15px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
  transition: 0.3s;
}

.logout-btn:hover {
  background: #00cc9f;
  color: white;
  box-shadow: 0 0 10px #00ffc3;
}
</style>
