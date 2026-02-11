<style>
    h6.card-title{
        color: var(--text-color);
    }
    p.card-subTitle{
        color: var(--text-color);
        font-size: 12px;
    }
    .toggle-button-cover {
  display: table-cell;
  position: relative;
  /* width: 200px;
  height: 140px; */
  box-sizing: border-box;
}

.button-cover {
  height: 40px;
  margin: 20px;
  background-color: #fff;
  box-shadow: 0 10px 20px -8px #c5d6d6;
  border-radius: 4px;
}

.button-cover:before {
  counter-increment: button-counter;
  content: counter(button-counter);
  position: absolute;
  right: 0;
  bottom: 0;
  color: #d7e3e3;
  font-size: 12px;
  line-height: 1;
  padding: 5px;
}

.button-cover,
.knobs,
.layer {
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
}

.button {
  position: relative;
  top: 50%;
  width: 74px;
  height: 36px;
  margin: -20px auto 0 auto;
  overflow: hidden;
}

/* .checkbox {
  position: relative;
  width: 100%;
  height: 100%;
  padding: 0;
  margin: 0;
  opacity: 0;
  cursor: pointer;
  z-index: 3;
} */

  .checkbox {
  position: absolute; /* instead of relative */
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  opacity: 0;
  cursor: pointer;
  z-index: 5; /* higher than knobs */
}


.knobs {
  z-index: 2;
}

.layer {
  width: 100%;
  background-color: #b5e4f7;
  transition: 0.3s ease all;
  z-index: 1;
}

.button.r,
.button.r .layer {
  border-radius: 100px;
}

#button-3 .knobs:before {
  content: "OFF";
  position: absolute;
  top: 5px;
  left: 4px;
  width: 27px;
  height: 27px;
  color: #fff;
  font-size: 9px;
  font-weight: bold;
  text-align: center;
  line-height: 1;
  padding: 9px 4px;
  background-color: #f44336; /* red */
  border-radius: 50%;
  transition: 0.3s ease all, left 0.3s cubic-bezier(0.18, 0.89, 0.35, 1.15);
}

#button-3 .checkbox:active + .knobs:before {
  width: 46px;
  border-radius: 100px;
}

#button-3 .checkbox:checked:active + .knobs:before {
  margin-left: -26px;
}

/* #button-3 .checkbox:checked + .knobs:before {
  content: "OFF";
  left: 42px;
  background-color: #f44336;
} */
#button-3 .checkbox:checked + .knobs:before {
  content: "ON";
  left: 42px;
  background-color: #03a9f4; /* blue */
}

/* Background when ON */
#button-3 .checkbox:checked ~ .layer {
  background-color: #b5e4f7; /* light blue */
}

/* Background when OFF */
#button-3 .layer {
  background-color: #fbdddd; /* light red */
}


.progress-container p{
    font-size: 12px;
}

.progress-bar{
    background: #e9ecef;
    height: 6px;
    border-radius: 5px;
}

.progress {
    transition: width 1s ease-in-out;
    height: 6px;
    border-radius: 3px;
}
 /* Skeleton loading animation */
 .skeleton {
        background: linear-gradient(90deg, #eee 25%, #ddd 50%, #eee 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.2s infinite ease-in-out;
        border-radius: 4px;
    }

    @keyframes skeleton-loading {
        0% {
            background-position: 200% 0;
        }
        100% {
            background-position: -200% 0;
        }
    }

    .skeleton-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 8px;
    }

    .skeleton-title {
        width: 180px;
        height: 16px;
        margin-bottom: 4px;
    }

    .skeleton-subtitle {
        width: 240px;
        height: 14px;
    }

    .skeleton-toggle {
        width: 50px;
        height: 24px;
    }

    .skeleton-text {
        height: 16px;
        width: 100px;
        margin-bottom: 8px;
    }

    .skeleton-bar {
        height: 6px;
        width: 100%;
    }

</style>

<div class="section">
    <div class="card main-card py-2">
        <div class="card-header d-flex justify-content-between align-items-center fleet-stats-header" style="border-bottom: 0 !important;">
            <!-- <div>
                <h6 class="card-title mb-0">Total Fleet Overview</h6>
                <p class="card-subTitle mb-2">Total Mileage This month (<span style="color: orange;">8,003.17 Km</span>)</p>
            </div>
            <div class="d-none d-lg-block d-md-block">
                <div class="toggle-button-cover">
                    <div class="button r" id="button-3">
                    <input type="checkbox" class="checkbox">
                    <div class="knobs"></div>
                    <div class="layer"></div>
                    </div>
                </div>
            </div> -->
        </div>
        <div class="card-body">
            <div id="fleet-stats" class="row"></div>
        </div>
    </div>
</div>

<script>
  

</script>