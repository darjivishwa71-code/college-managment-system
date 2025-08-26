<!-- sidebar.php -->
<div class="sidebar">
  <ul>
    <li><a href="admin_home.php">Dashboard</a></li>
    <li><a href="#">Students</a></li>
    <li><a href="#">Staff</a></li>
    <li><a href="#">Timetable</a></li>
    <li><a href="#">Announcements</a></li>
  </ul>
</div>

<style>
.sidebar {
  position: fixed;
  top: 60px;
  left: 0;
  width: 200px;
  height: 100%;
  background: #0f2027;
  padding: 20px;
  color: white;
}

.sidebar ul {
  list-style: none;
  padding: 0;
}

.sidebar ul li {
  margin: 20px 0;
}

.sidebar ul li a {
  color: #00ffc3;
  text-decoration: none;
  font-weight: 500;
  transition: 0.3s;
}

.sidebar ul li a:hover {
  color: #ffffff;
  text-shadow: 0 0 5px #00ffc3;
}
</style>
