<template>
    <div>
        <h2>登録されている全画像一覧</h2>

        <div v-if="images.length">
            <div
                v-for="img in images"
                :key="img.id"
                style="
                    margin-bottom: 20px;
                    border: 1px solid #ccc;
                    padding: 10px;
                "
            >
                <img
                    :src="`/storage/${img.path}`"
                    :alt="`画像ID: ${img.id}`"
                    style="max-width: 300px"
                />
                <p>ID: {{ img.id }}</p>
                <p>アクション: {{ actionLabel(img.ref1) }}</p>
                <p>自分のポジション: {{ positionLabel(img.ref2) }}</p>
                <p>相手のポジション: {{ positionLabel(img.ref3) }}</p>
                <button @click="deleteImage(img.id)">削除</button>
            </div>
        </div>
        <div v-else>画像が登録されていません。</div>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

const images = ref([]);

const positions = {
    1: "BB",
    2: "SB",
    3: "BTN",
    4: "CO",
    5: "HJ",
    6: "UTG",
};

function actionLabel(ref1) {
    if (ref1 === 1) return "OPEN";
    return `Facing${ref1}BET`;
}

function positionLabel(ref) {
    return `${ref} (${positions[ref] || "不明"})`;
}

async function fetchAllImages() {
    try {
        const res = await axios.get("/images/all");
        images.value = res.data;
    } catch (err) {
        console.error(err);
        alert("画像取得に失敗しました");
    }
}

async function deleteImage(id) {
    if (!confirm("本当に削除しますか？")) return;
    try {
        await axios.delete(`/image/${id}`);
        images.value = images.value.filter((img) => img.id !== id);
    } catch (err) {
        console.error(err);
        alert("削除に失敗しました");
    }
}

onMounted(() => {
    fetchAllImages();
});
</script>
