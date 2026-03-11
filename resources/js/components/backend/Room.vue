<template>
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10 col-xl-12">
        <div class="card mb-4 shadow-sm">
          <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center py-3">
            <div>
              <h5 class="card-title mb-0">Room List</h5>
            </div>

            <button class="btn btn-primary" type="button" @click="openCreateFromComponent">
              <i class="ti ti-plus me-1"></i> Add Room
            </button>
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
                  placeholder="Search room / floor..."
                  v-model="search"
                  @keyup.enter="fetchRooms(1)"
                />
              </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th style="width:70px">Sl</th>
                    <th style="width:130px">Image</th>
                    <th>Room</th>
                    <th style="width:180px">Floor</th>
                    <th style="width:110px">Room Size</th>
                    <th style="width:120px">Breakfast</th>
                    <th style="width:120px">Attached Bathroom</th>
                    <th style="width:120px">Max People</th>
                    <th style="width:120px">Balcony</th>
                    <th style="width:120px">windows</th>
                    <th style="width:120px">Room Type</th>
                    <th style="width:120px">AC Status</th>
                    <th style="width:140px">Actions</th>
                  </tr>
                </thead>

              <tbody v-if="rooms.length">
                <tr v-for="(r, idx) in rooms" :key="r.id">
                  <td>{{ from + idx }}</td>

                  <td>
                    <img v-if="r.image_url" :src="r.image_url" class="img-thumb" alt="room" />
                    <span v-else class="text-muted small">No image</span>
                  </td>

                  <td>
                    <div class="fw-semibold">Room {{ r.room_no }}</div>
                  </td>

                  <td>
                    <div class="fw-semibold">{{ r.floor?.name || "-" }}</div>
                  </td>

                  <td>
                    <span class="fw-semibold">{{ r.room_size ?? "-" }}</span>
                  </td>

                  <td>
                    <span class="fw-semibold">{{ r.breakfast ?? "-" }}</span>
                  </td>

                  <td>
                    <span class="fw-semibold">{{ r.attached_bathroom ?? "-" }}</span>
                  </td>

                  <td>
                    <span class="fw-semibold">{{ r.max_people ?? "-" }}</span>
                  </td>

                  <td>
                    <span class="fw-semibold">{{ r.balcony ?? "-" }}</span>
                  </td>

                  <td>
                    <span class="fw-semibold">{{ r.windows ?? "-" }}</span>
                  </td>

                  <td>
                    <span class="fw-semibold">{{ r.room_type ?? "-" }}</span>
                  </td>

                   <td>
                    <span class="fw-semibold">{{ r.ac_status ?? "-" }}</span>
                  </td>
                  
                  <td>
                    <div class="d-flex gap-2">
                      <button class="btn btn-sm btn-primary" @click="openEditModal(r)">
                        <i class="ti ti-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" @click="openDeleteModal(r)">
                        <i class="ti ti-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>


                <tbody v-else>
                  <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                      <span v-if="loading"><i class="fa fa-spinner fa-spin me-2"></i>Loading...</span>
                      <span v-else>No rooms found</span>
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
                <button
                  class="btn btn-sm btn-secondary"
                  :disabled="currentPage <= 1 || loading"
                  @click="fetchRooms(currentPage - 1)"
                >
                  Previous
                </button>

                <button
                  class="btn btn-sm btn-secondary"
                  :disabled="currentPage >= totalPages || loading"
                  @click="fetchRooms(currentPage + 1)"
                >
                  Next
                </button>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    <!-- CREATE COMPONENT -->
    <RoomCreate
      :show="showCreateModal"
      :base-url="url"
      @close="showCreateModal = false"
      @created="handleCreated"
    />

    <!-- EDIT MODAL -->
   <Teleport to="body">
  <transition name="slide-fade">
    <div v-if="edit.open" class="xmask" @click.self="closeEditModal">
      <div class="xwrap">
        <div class="xbox shadow-lg border-0" role="dialog" aria-modal="true">
          <div class="xhead d-flex justify-content-between align-items-center bg-light px-4 py-3 border-bottom">
            <div>
              <h5 class="mb-0 fw-bold">Edit Room</h5>
            </div>
            <button type="button" class="btn-close" @click="closeEditModal"></button>
          </div>

          <form @submit.prevent="updateRoom">
            <div class="xbody p-4 custom-scrollbar" style="max-height: 75vh; overflow-y: auto;">
              <div class="row g-4">
                
                <div class="col-12 col-lg-6">
                  <div class="mb-3">
                    <label class="form-label fw-bold">Room No</label>
                    <input class="form-control bg-light" :value="edit.form.room_no" disabled />
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-bold">Price <code>*</code></label>
                    <input type="number" class="form-control" v-model.number="edit.form.price" required />
                    <small v-if="errors.price" class="text-danger">{{ errors.price }}</small>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-bold">Room Size <code>*</code></label>
                    <input type="text" class="form-control" v-model.trim="edit.form.room_size" required />
                    <small v-if="errors.room_size" class="text-danger">{{ errors.room_size }}</small>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-bold">Max People <code>*</code></label>
                    <input type="number" class="form-control" v-model.number="edit.form.max_people" required />
                    <small v-if="errors.max_people" class="text-danger">{{ errors.max_people }}</small>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-bold">Breakfast <code>*</code></label>
                    <select class="form-select" v-model="edit.form.breakfast" required>
                      <option value="">select</option>
                      <option value="yes">yes</option>
                      <option value="no">no</option>
                    </select>
                  </div>
                </div>

                <div class="col-12 col-lg-6">
                  <div class="mb-4">
                    <label class="form-label fw-bold">Room Image</label>
                    <div class="image-preview-container border rounded overflow-hidden shadow-sm position-relative">
                       <img :src="edit.preview || edit.form.image_url || '/placeholder.jpg'" 
                            class="img-fluid w-100 object-fit-cover" style="height: 180px;" />
                       <div class="image-hover-overlay">
                          <input type="file" id="roomImgFile" class="d-none" accept="image/*" @change="onEditImageChange" />
                          <label for="roomImgFile" class="btn btn-sm btn-light shadow">
                            <i class="fa fa-camera me-1"></i> Change Photo
                          </label>
                       </div>
                    </div>
                    <small v-if="errors.image" class="text-danger d-block mt-1">{{ errors.image }}</small>
                  </div>

                  <div class="row g-2">
                    <div class="col-6">
                      <label class="form-label small fw-bold text-uppercase">Attached Bathroom <code>*</code></label>
                      <select class="form-select" v-model="edit.form.attached_bathroom" required>
                        <option value="">select</option>
                        <option value="yes">yes</option>
                        <option value="no">no</option>
                      </select>
                    </div>
                    <div class="col-6">
                      <label class="form-label small fw-bold text-uppercase">Room Type <code>*</code></label>
                      <select class="form-select" v-model="edit.form.room_type" required>
                        <option value="">Select</option>
                        <option value="Singel">Singel</option>
                        <option value="Doubel">Doubel</option>
                      </select>
                    </div>
                    <div class="col-6">
                      <label class="form-label small fw-bold text-uppercase">AC Status<code>*</code></label>
                      <select class="form-select" v-model.number="edit.form.acstatus" required>
                        <option value="">select</option>
                        <option :value="1">Ac</option>
                        <option :value="2">Non Ac</option>
                      </select>
                    </div>
                    <div class="col-6">
                      <label class="form-label small fw-bold text-uppercase">Windows <code>*</code></label>
                      <select class="form-select" v-model="edit.form.windows" required>
                        <option value="">select</option>
                        <option value="yes">yes</option>
                        <option value="no">no</option>
                      </select>
                    </div>
                    <div class="col-12 mt-2">
                      <label class="form-label small fw-bold text-uppercase">Balcony <code>*</code></label>
                      <select class="form-select" v-model="edit.form.balcony" required>
                        <option value="">select</option>
                        <option value="yes">yes</option>
                        <option value="no">no</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="xfoot p-3 bg-light border-top d-flex justify-content-end gap-2">
              <button type="button" class="btn btn-outline-secondary px-4" @click="closeEditModal">Cancel</button>
              <button type="submit" class="btn btn-success px-4" :disabled="savingEdit">
                <span v-if="savingEdit"><i class="fa fa-spinner fa-spin me-1"></i> Updating...</span>
                <span v-else><i class="ti ti-device-floppy me-1"></i> Update</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </transition>
</Teleport>

    <!-- DELETE MODAL -->
    <Teleport to="body">
      <transition name="slide-fade">
        <div v-if="del.open" class="xmask" @click.self="closeDelete">
          <div class="xwrap">
            <div class="xbox xsmall" role="dialog" aria-modal="true">
              <div class="xhead d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-danger">Delete Room</h5>
                <button type="button" class="btn btn-sm btn-light" @click="closeDelete">
                  <i class="fa fa-times"></i>
                </button>
              </div>

              <div class="xbody">
                <div class="alert alert-warning mb-0">
                  Are you sure you want to delete: <b>Room {{ del.item?.room_no }}</b> ?
                </div>
              </div>

              <div class="xfoot d-flex justify-content-end gap-2">
                <button class="btn btn-outline-secondary" type="button" @click="closeDelete">Cancel</button>
                <button class="btn btn-danger" type="button" :disabled="savingDelete" @click="confirmDelete">
                  <span v-if="savingDelete"><i class="fa fa-spinner fa-spin me-1"></i> Deleting...</span>
                  <span v-else>Yes, Delete</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </transition>
    </Teleport>

  </div>
</template>

<script>
import axios from "axios";
import Toastify from "toastify-js";
import "toastify-js/src/toastify.css";
import RoomCreate from "../../components/createform/RoomCreate.vue";

export default {
  name: "RoomList",
  components: { RoomCreate },

  data() {
    return {
      url: this.$store?.state?.url || "/",
      showCreateModal: false,

      rooms: [],
      loading: false,
      search: "",
      perPage: 10,

      currentPage: 1,
      totalPages: 1,
      total: 0,
      from: 1,

      edit: {
        open: false,
        form: {
          id: null,
          room_no: "",
          price: "",
          room_size: "",
          max_people: "",
          breakfast: "",
          attached_bathroom: "",
          room_type: "",
          ac_status: "",
          acstatus: "", 
          windows: "",
          balcony: "",
          image: null,
          image_url: "",
        },
        preview: "",
      },

      del: { open: false, item: null },

      savingEdit: false,
      savingDelete: false,
      errors: {},
      _t: null,
    };
  },

  mounted() {
    this.fetchRooms(1);
  },

  watch: {
    search() {
      clearTimeout(this._t);
      this._t = setTimeout(() => this.fetchRooms(1), 300);
    },
    perPage() {
      this.fetchRooms(1);
    },
    showCreateModal() {
      this.syncBodyOverflow();
    },
    "edit.open"() {
      this.syncBodyOverflow();
    },
    "del.open"() {
      this.syncBodyOverflow();
    },


    "edit.form.acstatus"(v) {
    if (v === 1) this.edit.form.ac_status = "Ac";
    else if (v === 2) this.edit.form.ac_status = "Non Ac";
    else this.edit.form.ac_status = "";
    },

  },

  beforeUnmount() {
    clearTimeout(this._t);
    this.cleanEditPreview();
    document.body.style.overflow = "";
  },

  methods: {
    syncBodyOverflow() {
      const anyOpen = this.showCreateModal || this.edit.open || this.del.open;
      document.body.style.overflow = anyOpen ? "hidden" : "";
    },

    toast(text, type = "success") {
      const bg =
        type === "success"
          ? "linear-gradient(to right, #00b09b, #96c93d)"
          : type === "warning"
          ? "linear-gradient(to right, #f59e0b, #fbbf24)"
          : "linear-gradient(to right, #ff5f6d, #ffc371)";

      Toastify({
        text: text || (type === "success" ? "Done ✅" : "Something went wrong "),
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

    async fetchRooms(page = 1) {
      this.loading = true;
      try {
        const res = await axios.get(this.endpoint("rooms-get"), {
          params: { page, per_page: this.perPage, search: this.search },
        });

        this.rooms = res.data.data || [];
        this.currentPage = res.data.current_page || 1;
        this.totalPages = res.data.last_page || 1;
        this.total = res.data.total || 0;
        this.from = res.data.from || 1;
      } catch (e) {
        console.error(e);
        this.toast("Failed to load rooms", "error");
      } finally {
        this.loading = false;
      }
    },

    openCreateFromComponent() {
      this.showCreateModal = true;
    },

    async handleCreated() {
      this.showCreateModal = false;
      await this.fetchRooms(this.currentPage);
    },

    // ========= EDIT =========
    openEditModal(r) {
      this.errors = {};
      this.cleanEditPreview();
      this.edit.form = {
        id: r.id,
        room_no: r.room_no,
        price: r.price ?? "",
        room_size: r.room_size ?? "",
        max_people: r.max_people ?? "",
        breakfast: r.breakfast ?? "",
        attached_bathroom: r.attached_bathroom ?? "",
        room_type: r.room_type ?? "",
        acstatus: r.acstatus ?? (r.ac_status === "Ac" ? 1 : r.ac_status === "Non Ac" ? 2 : ""),
        ac_status: r.ac_status ?? "",
        windows: r.windows ?? "",
        balcony: r.balcony ?? "",
        image: null,
        image_url: r.image_url || "",
      };

      this.edit.open = true;
    },

    closeEditModal() {
      this.edit.open = false;
      this.errors = {};
      this.cleanEditPreview();
    },

    cleanEditPreview() {
      if (this.edit.preview) URL.revokeObjectURL(this.edit.preview);
      this.edit.preview = "";
    },

    onEditImageChange(e) {
      const file = e.target?.files?.[0] || null;
      this.edit.form.image = file;
      this.errors.image = null;

      this.cleanEditPreview();
      this.edit.preview = file ? URL.createObjectURL(file) : "";
    },

    async updateRoom() {
      this.savingEdit = true;
      try {
        const fd = new FormData();
        fd.append("price", this.edit.form.price);
        fd.append("room_size", this.edit.form.room_size);
        fd.append("max_people", this.edit.form.max_people);
        fd.append("breakfast", this.edit.form.breakfast);
        fd.append("attached_bathroom", this.edit.form.attached_bathroom);
        fd.append("room_type", this.edit.form.room_type);
        fd.append("ac_status", this.edit.form.ac_status);
        fd.append("windows", this.edit.form.windows);
        fd.append("balcony", this.edit.form.balcony);
        fd.append("acstatus", this.edit.form.acstatus);
   
        if (this.edit.form.image) fd.append("image", this.edit.form.image);

        const res = await axios.post(this.endpoint(`room-update/${this.edit.form.id}`), fd, {
          headers: { "Content-Type": "multipart/form-data" },
        });

        this.toast(res.data?.message || "Updated ✅", "success");
        this.closeEditModal();
        await this.fetchRooms(this.currentPage);
      } catch (e) {
        const data = e?.response?.data;
        if (e?.response?.status === 422 && data?.errors) {
          Object.keys(data.errors).forEach((k) => {
            this.errors[k] = Array.isArray(data.errors[k]) ? data.errors[k][0] : data.errors[k];
          });
          this.toast(data?.message || "Validation error", "error");
        } else {
          this.toast(data?.message || "Update failed", "error");
        }
      } finally {
        this.savingEdit = false;
      }
    },

    // ========= DELETE =========
    openDeleteModal(r) {
      this.del.item = r;
      this.del.open = true;
    },

    closeDelete() {
      this.del.open = false;
      this.del.item = null;
    },

    async confirmDelete() {
      if (!this.del.item?.id) return;

      this.savingDelete = true;
      try {
        const res = await axios.delete(this.endpoint(`room-delete/${this.del.item.id}`));
        this.toast(res.data?.message || "Room deleted ✅", "success");
        this.closeDelete();

        const willBeEmpty = this.rooms.length === 1 && this.currentPage > 1;
        const page = willBeEmpty ? this.currentPage - 1 : this.currentPage;
        await this.fetchRooms(page);
      } catch (e) {
        const data = e?.response?.data;
        this.toast(data?.message || "Delete failed", "error");
      } finally {
        this.savingDelete = false;
      }
    },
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

/* modals */
.xmask{
  position: fixed;
  inset: 0;
  z-index: 20000;
  background: rgba(0,0,0,.55);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
  overflow-y: auto;
}
.xwrap{ width: 100%; min-height: 100vh; display:flex; align-items:center; justify-content:center; }
.xbox{
  width: min(94vw, 980px);
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 18px 55px rgba(0,0,0,.25);
  border: 1px solid rgba(0,0,0,.06);
  overflow: hidden;
  display:flex;
  flex-direction: column;
}
.xbox.xsmall{ width: min(94vw, 520px); }
.xhead{ padding: 14px 16px; border-bottom: 1px solid #eef2f7; background: #fff; }
.xbody{ padding: 16px; max-height: calc(100vh - 190px); overflow: auto; }
.xfoot{ padding: 12px 16px; border-top: 1px solid #eef2f7; background: #fff; }

.preview-box{
  width: 100%;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  overflow: hidden;
  background: #fff;
}
.preview-box img{
  width: 100%;
  height: 170px;
  object-fit: cover;
  display: block;
}

.slide-fade-enter-active,
.slide-fade-leave-active{ transition: all .18s ease; }
.slide-fade-enter-from,
.slide-fade-leave-to{ opacity: 0; transform: translateY(10px) scale(.98); }

/* edit css */

.xbox {
  border-radius: 12px;
  max-width: 850px;
  background: #fff;
}

.image-preview-container {
  background: #f8f9fa;
  min-height: 180px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.image-hover-overlay {
  position: absolute;
  top: 0; left: 0; width: 100%; height: 100%;
  background: rgba(0,0,0,0.25);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: 0.3s;
}

.image-preview-container:hover .image-hover-overlay {
  opacity: 1;
}

.form-control, .form-select {
  border-radius: 8px;
  padding: 0.6rem 0.75rem;
  border: 1px solid #dce0e4;
}

.form-control:focus, .form-select:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
}

.custom-scrollbar::-webkit-scrollbar {
  width: 5px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #ddd;
  border-radius: 10px;
}
</style>
