<template>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <router-link class="navbar-brand fw-bold" to="/">MK</router-link>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <router-link class="nav-link" to="/">หน้าร้าน</router-link>
          </li>
          <li class="nav-item" v-if="isLoggedIn">
            <router-link class="nav-link" to="/pro">จัดการสินค้า</router-link>
          </li>
          <li class="nav-item" v-if="isLoggedIn">
            <router-link class="nav-link" to="/ey">employees</router-link>
          </li>
          <li class="nav-item" v-if="!isLoggedIn">
            <router-link class="nav-link" to="/ln">login</router-link>
          </li>
          <li class="nav-item" v-else>
            <button type="button" class="nav-link btn btn-link" @click="logout">ออกจากระบบ</button>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</template>

<script>
export default {
  data() {
    return {
      isLoggedIn: localStorage.getItem("adminLogin") === "true"
    };
  },
  watch: {
    $route() {
      this.syncLoginState();
    }
  },
  methods: {
    syncLoginState() {
      this.isLoggedIn = localStorage.getItem("adminLogin") === "true";
    },
    logout() {
      localStorage.removeItem("adminLogin");
      localStorage.removeItem("user");
      this.isLoggedIn = false;
      this.$router.replace("/");
    }
  }
};
</script>