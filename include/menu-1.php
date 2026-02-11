<style>
  :root {
    --body-color: #ebf0ff;
    --sidebar-color: #fff;
    --primary-color: #4070f4;
    --primary-color-light: #f6f5ff;
    --toggle-color: #ddd;
    --text-color: #707070;
    --tran-02: all 0.2s ease;
    --tran-03: all 0.3s ease;
    --tran-04: all 0.4s ease;
    --tran-05: all 0.5s ease;
  }
  body.dark {
    --body-color: #18191a;
    --sidebar-color: #242526;
    --primary-color: #3a3b3c;
    --primary-color-light: #3a3b3c;
    --toggle-color: #6f6f6f;
    --text-color: #ccc;
  }
  
  * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
  }
  body {
      min-height: 100%;
      background-color: var(--body-color);
    transition: var(--tran-05);
  }
  nav {
      position: fixed;
      top: 0;
      left: 0;
      height: 70px;
      width: 100%;
      display: flex;
      align-items: center;
      background: var(--primary-color-light);
      box-shadow: 0 0 1px rgba(0, 0, 0, 0.1);
    transition: var(--tran-05);
      .logo {
          display: flex;
          align-items: center;
          margin: 0 24px;
      }
      .sidebar {
          position: fixed;
          top: 0;
          left: -100%;
          height: 100%;
          width: 260px;
          padding: 20px 0;
          background: var(--sidebar-color);
          box-shadow: 0 5px 1px rgba(0, 0, 0, 0.1);
          transition: all 0.4s ease;
      }
  }
  .logo {
      .menu-icon {
          color: var(--text-color);;
          font-size: 24px;
          margin-right: 14px;
          cursor: pointer;
      }
      .logo-name {
          color: var(--text-color);;
          font-size: 22px;
          font-weight: 500;
      }
  }
  nav.open {
      .sidebar {
          left: 0;
      }
      ~ {
          .overlay {
              opacity: 1;
              left: 260px;
              pointer-events: auto;
          }
      }
  }
  .sidebar {
      .sidebar-content {
          display: flex;
          height: 100%;
          flex-direction: column;
          justify-content: space-between;
          padding: 30px 16px;
      }
  }
  .sidebar-content {
      .list {
      list-style: none;
      
          .nav-link {
        display: flex;
        align-items: center;
        margin: 8px 0;
        padding: 14px 12px;
        border-radius: 8px;
        text-decoration: none;
        transition: var(--tran-02);
        &:hover {
          background-color: var(--primary-color);
          .icon {
            color: #fff;
          }
          .link {
            color: #fff;
          }
        }
  
        .icon {
          margin-right: 14px;
          font-size: 20px;
          color: var(--text-color);
        }
        .link {
          font-size: 16px;
          color: var(--text-color);
          font-weight: 400;
        }
      }
    }
    .mode {
      display: flex;
      align-items: center;
      margin-top: 10px;
      border-radius: 6px;
      background-color: var(--primary-color-light);
      position: relative;
      transition: var(--tran-05);
      list-style: none;
  
      .text {
        color: var(--text-color);
        transition: var(--tran-03);
      }
      .sun-moon {
        height: 50px;
        width: 45px;
        display: flex;
        align-items: center;
        justify-content: space-around;
        i {
          position: absolute;
          color: var(--text-color);
          transition: var(--tran-03);
  
          &.sun {
            opacity: 0;
          }
        }
      }
      .toggle-switch {
        position: absolute;
        right: 0;
        height: 100%;
        min-width: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        cursor: pointer;
      }
  
      .toggle-switch .switch {
        position: relative;
        height: 22px;
        width: 40px;
        border-radius: 25px;
        background-color: var(--toggle-color);
        transition: var(--tran-05);
      }
  
      .switch::before {
        content: "";
        position: absolute;
        height: 15px;
        width: 15px;
        border-radius: 50%;
        top: 50%;
        left: 5px;
        transform: translateY(-50%);
        background-color: var(--sidebar-color);
        transition: var(--tran-04);
      }
    }
  }
  
  .overlay {
      position: fixed;
      top: 0;
      left: -100%;
      height: 1000vh;
      width: 200%;
      opacity: 0;
      pointer-events: none;
      transition: all 0.4s ease;
      background: rgba(0, 0, 0, 0.3);
  }
  
  body.dark {
    .mode {
      .sun-moon i {
        &.sun {
          opacity: 1;
        }
  
        &.moon {
          opacity: 0;
        }
      }
    }
    .switch {   
      &::before {
        left: 20px !important;
      }
    }
  }
</style>




<nav class="open">
  <div class="logo">
    <i class="fa-solid fa-bars menu-icon"></i>
    <span class="logo-name">Codepen</span>
  </div>
  <div class="sidebar">
    <div class="logo">
      <i class="fa-solid fa-bars menu-icon"></i>
      <span class="logo-name">Codepen</span>
    </div>

    <div class="sidebar-content">
      <ul class="lists p-0">
        <li class="list">
          <a href="#" class="nav-link">
            <i class="fa fa-house icon"></i>
            <span class="link">Dashboard</span>
          </a>
        </li>
        <li class="list">
          <a href="#" class="nav-link">
            <i class="fa fa-bell icon"></i>
            <span class="link">Notifications</span>
          </a>
        </li>
        <li class="list">
          <a href="#" class="nav-link">
            <i class="fa fa-comment-dots icon"></i>
            <span class="link">Messages</span>
          </a>
        </li>
        <li class="list">
          <a href="#" class="nav-link">
            <i class="fa fa-chart-pie icon"></i>
            <span class="link">Analytics</span>
          </a>
        </li>
        <li class="list">
          <a href="#" class="nav-link">
            <i class="fa fa-heart icon"></i>
            <span class="link">Likes</span>
          </a>
        </li>
        <li class="list">
          <a href="#" class="nav-link">
            <i class="fa fa-folder-open icon"></i>
            <span class="link">Files</span>
          </a>
        </li>
      </ul>

      <div class="bottom-content">
        <li class="list">
          <a href="#" class="nav-link">
            <i class="fa fa-cog icon"></i>
            <span class="link">Settings</span>
          </a>
        </li>
        <li class="list">
          <a href="#" class="nav-link">
            <i class="fa fa-right-from-bracket icon"></i>
            <span class="link">Logout</span>
          </a>
        </li>
        <li class="mode">
          <div class="sun-moon">
            <i class='fa fa-moon icon moon'></i>
            <i class='fa fa-sun icon sun'></i>
          </div>
          <span class="mode-text text">Dark mode</span>

          <div class="toggle-switch">
            <span class="switch"></span>
          </div>
        </li>
      </div>
    </div>
  </div>
</nav>

<section class="overlay"></section>


<!-- Button trigger modal -->
<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
  Launch static backdrop modal
</button> -->

<!-- Modal -->



<script>
    const body = document.querySelector("body"),
    navBar = document.querySelector("nav"),
    menuBtns = document.querySelectorAll(".menu-icon"),
    overlay = document.querySelector(".overlay"),
    modeSwitch = body.querySelector(".toggle-switch"),
    modeText = body.querySelector(".mode-text");

menuBtns.forEach((menuBtn) => {
    menuBtn.addEventListener("click", () => {
        navBar.classList.toggle("open");
    });
});

overlay.addEventListener("click", () => {
    navBar.classList.remove("open");
});

modeSwitch.addEventListener("click", () => {
    body.classList.toggle("dark");

    if (body.classList.contains("dark")) {
        modeText.innerText = "Light mode";
    } else {
        modeText.innerText = "Dark mode";
    }
});
</script>
