<template>
  <main class="container py-4">
    <div class="text-center mb-4">
      <h1 class="h3">รายการสินค้า</h1>
      <p class="text-muted mb-0">เลือกชมสินค้าของเรา</p>
    </div>

    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">กำลังโหลดข้อมูล...</span>
      </div>
      <p class="mt-2 mb-0">กำลังโหลดข้อมูลสินค้า...</p>
    </div>

    <div v-else-if="error" class="alert alert-danger" role="alert">
      {{ error }}
    </div>

    <div v-else-if="products.length === 0" class="alert alert-info text-center">
      ยังไม่มีสินค้าในขณะนี้
    </div>

    <div v-else class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
      <div v-for="product in products" :key="product.product_id" class="col">
        <article class="card h-100 shadow-sm">
          <img
            v-if="product.image"
            :src="imageUrl(product.image)"
            :alt="product.product_name"
            class="card-img-top product-image"
          />
          <div v-else class="product-image-placeholder">
            ไม่มีรูปภาพ
          </div>
          <div class="card-body d-flex flex-column">
            <h2 class="h6 card-title">{{ product.product_name }}</h2>
            <p class="card-text text-muted small flex-grow-1">
              {{ product.description || "ไม่มีรายละเอียดสินค้า" }}
            </p>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <strong class="text-primary">{{ formatPrice(product.price) }} บาท</strong>
              <span class="badge" :class="Number(product.stock) > 0 ? 'text-bg-success' : 'text-bg-secondary'">
                {{ Number(product.stock) > 0 ? `เหลือ ${product.stock} ชิ้น` : "สินค้าหมด" }}
              </span>
            </div>
          </div>
        </article>
      </div>
    </div>
  </main>
</template>

<script>
import { onMounted, ref } from "vue";

const apiUrl = `${window.location.protocol}//${window.location.hostname}/final_68703256/php_api/Products.php`;
const uploadsUrl = `${window.location.protocol}//${window.location.hostname}/final_68703256/php_api/uploads/`;

export default {
  name: "ShopView",
  setup() {
    const products = ref([]);
    const loading = ref(true);
    const error = ref("");

    const fetchProducts = async () => {
      try {
        const response = await fetch(apiUrl);
        const result = await response.json();
        if (!response.ok || !result.success || !Array.isArray(result.data)) {
          throw new Error(result.message || "โหลดข้อมูลสินค้าไม่สำเร็จ");
        }
        products.value = result.data;
      } catch (err) {
        error.value = err.message || "เกิดข้อผิดพลาดขณะโหลดข้อมูลสินค้า";
      } finally {
        loading.value = false;
      }
    };

    const imageUrl = (image) => `${uploadsUrl}${encodeURIComponent(image)}`;
    const formatPrice = (price) => Number(price).toLocaleString("th-TH", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });

    onMounted(fetchProducts);

    return { products, loading, error, imageUrl, formatPrice };
  }
};
</script>

<style scoped>
.product-image,
.product-image-placeholder {
  height: 190px;
}

.product-image {
  object-fit: contain;
  padding: 0.75rem;
  background: #fff;
}

.product-image-placeholder {
  display: grid;
  place-items: center;
  color: #6c757d;
  background: #f8f9fa;
}
</style>
