<template>
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10 col-xl-12">

        <div class="card mb-4 shadow-sm">
          <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center py-3">
            <div>
              <h5 class="card-title mb-0">Floor List</h5>
              <small class="text-muted">Manage floor images and floor names</small>
            </div>

            <!-- ✅ prevent reload -->
            <a href="#" class="btn btn-primary" @click.prevent="openModal">
              <i class="ti ti-plus me-1"></i> Add Floor
            </a>
          </div>

          <div class="card-body">

            <!-- Top controls -->
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
              <div class="d-flex align-items-center gap-2">
                <label class="small text-muted mb-0">Rows:</label>
                <select class="form-select form-select-sm" style="width:90px" v-model.number="perPage">
                  <option :value="5">5</option>
                  <option :value="10">10</option>
                  <option :value="20">20</option>
                  <option :value="50">50</option>
                </select>
              </div>

              <div class="d-flex gap-2 align-items-center">
                <input
                  type="text"
                  class="form-control form-control-sm"
                  style="width: 240px;"
                  placeholder="Search floor name..."
                  v-model="search"
                />
                <span class="small text-muted" v-if="loading">
                  <i class="fa fa-spinner fa-spin me-1"></i> Loading
                </span>
              </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th style="width:70px">Sl</th>
                    <th style="width:130px">Image</th>
                    <th>Floor name</th>
                    <th style="width:140px">Actions</th>
                  </tr>
                </thead>

                <tbody v-if="floors.length">
                  <tr v-for="(f, idx) in floors" :key="f.id">
                    <td>{{ from + idx }}</td>

                    <td>
                      <img v-if="f.image_url" :src="f.image_url" class="img-thumb" alt="floor" />
                      <span v-else class="text-muted small">No image</span>
                    </td>

                    <td>
                      <div class="fw-semibold">{{ f.name }}</div>
                      <small class="text-muted">#{{ f.id }}</small>
                    </td>

                    <td>
                      <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-primary" @click="openEditModal(f)">
                          <i class="ti ti-edit"></i>
                        </button>

                        <button class="btn btn-sm btn-danger" @click="openDeleteModal(f)">
                          <i class="ti ti-trash"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>

                <tbody v-else>
                  <tr>
                    <td colspan="4" class="text-center py-4 text-muted">
                      <span v-if="loading"><i class="fa fa-spinner fa-spin me-2"></i>Loading...</span>
                      <span v-else>No floors found</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
              <div class="small text-muted">
                Total: {{ total }} | Page: {{ currentPage }} / {{ totalPages }}
              </div>

              <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-secondary" :disabled="currentPage <= 1 || loading" @click="fetchFloors(currentPage - 1)">
                  Previous
                </button>
                <button class="btn btn-sm btn-secondary" :disabled="currentPage >= totalPages || loading" @click="fetchFloors(currentPage + 1)">
                  Next
                </button>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>

    <!-- ✅ Create Modal Component -->
    <FloorCreate
      :show-modal="showModal"
      @close="closeModal"
      @created="afterCreated"
    />

  </div>
</template>

<script>
import FloorCreate from "../../components/createform/FloorCreate.vue";
import axios from "axios";
import Toastify from "toastify-js";
import "toastify-js/src/toastify.css";

export default {
  name: "FloorList",
  components: { FloorCreate },

  data() {
    return {
      url: this.$store?.state?.url || "/",

      floors: [],
      showModal: false,

      loading: false,
      saving: false,

      search: "",
      perPage: 10,

      currentPage: 1,
      totalPages: 1,
      total: 0,
      from: 1,

      // keep your edit/delete states if you want
      editForm: { id: null, name: "", image: null, image_url: "" },
      editPreview: "",
      deleteItem: null,
      errors: {},

      _t: null,
    };
  },

  mounted() {
    this.fetchFloors(1);
  },

  watch: {
    search() {
      clearTimeout(this._t);
      this._t = setTimeout(() => this.fetchFloors(1), 300);
    },
    perPage() {
      this.fetchFloors(1);
    },
  },

  beforeUnmount() {
    clearTimeout(this._t);
  },

  methods: {
    toast(text, type = "success") {
      const bg =
        type === "success"
          ? "linear-gradient(to right, #00b09b, #96c93d)"
          : type === "warning"
          ? "linear-gradient(to right, #f59e0b, #fbbf24)"
          : "linear-gradient(to right, #ff5f6d, #ffc371)";

      Toastify({
        text: text || (type === "success" ? "Done ✅" : "Something went wrong ❌"),
        duration: 2500,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: bg,
      }).showToast();
    },

    endpoint(path) {
      return this.url.replace(/\/?$/, "/") + path.replace(/^\//, "");
    },

    openModal() {
      this.showModal = true;
    },

    closeModal() {
      this.showModal = false;
    },

    // ✅ create success হলে list refresh
    afterCreated(message) {
      this.toast(message || "Floor created ✅", "success");
      this.closeModal();
      this.fetchFloors(1);
    },

    async fetchFloors(page = 1) {
      this.loading = true;
      try {
        const res = await axios.get(this.endpoint("floors-get"), {
          params: { page, per_page: this.perPage, search: this.search },
        });

        this.floors = res.data.data || [];
        this.currentPage = res.data.current_page || 1;
        this.totalPages = res.data.last_page || 1;
        this.total = res.data.total || 0;
        this.from = res.data.from || 1;
      } catch (e) {
        console.error(e);
        this.toast("Failed to load floors ❌", "error");
      } finally {
        this.loading = false;
      }
    },

    // আপনার edit/delete modal code আগের মত রাখতে চাইলে এখানে methods থাকবে
    openEditModal() {},
    openDeleteModal() {},
  },
};
</script>

<style scoped>
.img-thumb{
  width: 90px;
  height: 60px;
  object-fit: cover;
  border-radius: 10px;
  border: 1px solid #e5e7eb;
  background: #fff;
}

/*bookin siderbar */

.room-box{
  width: 56px;
  height: 56px;
  border-radius: 14px;
  border: 2px solid #d9d9d9;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  cursor: pointer;
  user-select: none;
  transition: transform .08s ease, background .15s ease, border-color .15s ease;
  font-size: 18px;
}

.room-box:hover{
  transform: translateY(-1px);
  border-color: #bfbfbf;
}

/* Selected */
.room-box.is-selected{
  background: #0aa84f;
  border-color: #0aa84f;
  color: #fff;
}

.room-box.is-disabled{
  background:#dcdcdc;
  border-color:#dcdcdc;
  color:#8a8a8a;
  cursor:not-allowed;
  pointer-events:none;
  opacity:1;
}

.hiddendisplay{
  display:none;
}

/* Floating Booking Button */
.floating-support{
  position: fixed;
  right: 0;
  top: 50%;
  transform: translateY(-50%);
  z-index: 9999;
}

.support-btn{
  display: flex;
  align-items: center;
  gap: 8px;
  border: none;
  padding: 14px 18px;
  background: linear-gradient(135deg,#0a8f4d,#13b364);
  color: #fff;
  font-size: 16px;
  font-weight: 600;
  box-shadow: 0 10px 25px rgba(0,0,0,.2);
  cursor: pointer;
  transition: all .3s ease;
  border-radius: 12px 0 0 12px;
}

.support-btn i{
  font-size: 20px;
}

.support-btn:hover{
  transform: translateX(-6px);
  box-shadow: 0 15px 35px rgba(0,0,0,.25);
  background: linear-gradient(135deg,#0c7e45,#0fa65a);
}

/* ========== BOOKING PANEL LAYOUT ========== */
.booking-canvas{
  width: min(100vw, 560px) !important;
}

.offcanvas.offcanvas-end.booking-canvas{
  width: min(100vw, 560px) !important;
}

.booking-canvas-body{
  padding: 12px;
  overflow-y: auto;
  overflow-x: hidden;
}

.bk-seat-center{
  display: block !important;
  align-items: flex-start !important;
  justify-content: flex-start !important;
}

.bk-block{
  width: 100%;
}

.seat-grid-card{
  width: 100%;
  background: #fff;
  border: 1px solid #e6e6e6;
  border-radius: 18px;
  padding: 14px 12px 90px;
}

.seat-wrapper{
  width: 100%;
  overflow: hidden;
}

/* room row */
.seat-wrapper > .col-12,
.room-grid{
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 14px;
  width: 100%;
  max-width: 380px;
  margin: 0 auto;
}

/* sticky bar */
.bk-sticky{
  position: sticky;
  bottom: 0;
  z-index: 30;
  margin-top: 16px;
  background: #079647;
  color: #fff;
  border-radius: 18px;
  padding: 14px 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
}

.bk-sticky-left{
  min-width: 0;
}

.bk-count{
  font-weight: 700;
  font-size: 16px;
  line-height: 1.2;
}

.bk-sub{
  font-size: 14px;
  opacity: .95;
  word-break: break-word;
}

.bk-sticky-right{
  display: flex;
  align-items: center;
  gap: 12px;
  flex-shrink: 0;
}

.bk-total{
  font-size: 18px;
  font-weight: 800;
  white-space: nowrap;
}

.bk-btn{
  border: none;
  background: #fff;
  color: #079647;
  font-weight: 700;
  border-radius: 14px;
  padding: 10px 18px;
  min-width: 110px;
}

.bk-btn:disabled{
  opacity: .6;
  cursor: not-allowed;
}

/* ========== TABLET ========== */
@media (max-width: 991.98px){
  .seat-wrapper > .col-12,
  .room-grid{
    gap: 12px;
    max-width: 350px;
  }

  .room-box{
    width: 54px;
    height: 54px;
    font-size: 17px;
  }
}

/* ========== MOBILE ========== */
@media (max-width: 768px){
  .floating-support{
    right: 0;
    top: 55%;
  }

  .support-btn{
    padding: 12px 14px;
    font-size: 14px;
  }

  .support-btn i{
    font-size: 18px;
  }

  .booking-canvas,
  .offcanvas.offcanvas-end.booking-canvas{
    width: 100vw !important;
    max-width: 100vw !important;
  }

  .booking-canvas-body{
    padding: 10px;
  }

  .seat-grid-card{
    padding: 12px 8px 86px;
    border-radius: 16px;
  }

  /* 5 room same design keep */
  .seat-wrapper > .col-12,
  .room-grid{
    gap: 10px;
    max-width: 300px;
  }

  .room-box{
    width: 46px;
    height: 46px;
    border-radius: 12px;
    font-size: 16px;
  }

  .bk-sticky{
    padding: 12px;
    border-radius: 16px;
    gap: 10px;
  }

  .bk-count{
    font-size: 15px;
  }

  .bk-sub{
    font-size: 13px;
  }

  .bk-total{
    font-size: 16px;
  }

  .bk-btn{
    min-width: 92px;
    padding: 9px 14px;
    border-radius: 12px;
  }
}

/* ========== SMALL MOBILE ========== */
@media (max-width: 480px){
  .booking-canvas-body{
    padding: 8px;
  }

  .seat-grid-card{
    padding: 12px 6px 82px;
  }

  /* keep 5 items in one row */
  .seat-wrapper > .col-12,
  .room-grid{
    gap: 8px;
    max-width: 272px;
  }

  .room-box{
    width: 42px;
    height: 42px;
    border-radius: 11px;
    font-size: 15px;
  }

  .bk-sticky{
    padding: 10px 12px;
    gap: 10px;
  }

  .bk-sticky-right{
    gap: 8px;
  }

  .bk-total{
    font-size: 15px;
  }

  .bk-btn{
    min-width: 86px;
    padding: 8px 12px;
  }
}
    
</style>



