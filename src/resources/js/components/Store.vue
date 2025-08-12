<template>
    <div>
        <h1>画像アップロード</h1>

        <!-- アクション -->
        <label>アクション</label>
        <select v-model="ref1">
            <option :value="1">1（OPEN）</option>
            <option v-for="n in 4" :key="'ref1-' + (n + 1)" :value="n + 1">
                {{ n + 1 }}（Facing{{ n + 1 }}BET）
            </option>
        </select>

        <!-- 自分のポジション -->
        <label>自分のポジション</label>
        <select v-model="ref2">
            <option
                v-for="pos in positions"
                :key="'ref2-' + pos.value"
                :value="pos.value"
            >
                {{ pos.label }}
            </option>
        </select>

        <!-- 相手のポジション -->
        <label>相手のポジション</label>
        <select v-model="ref3">
            <option
                v-for="pos in positions"
                :key="'ref3-' + pos.value"
                :value="pos.value"
            >
                {{ pos.label }}
            </option>
        </select>

        <!-- ファイル選択 -->
        <label>画像ファイル</label>
        <input type="file" @change="onFileChange" />

        <button @click="uploadImage">アップロード</button>
    </div>
</template>

<script setup>
import { ref } from "vue";
import axios from "axios";

const positions = [
    { value: 1, label: "1 BB" },
    { value: 2, label: "2 SB" },
    { value: 3, label: "3 BTN" },
    { value: 4, label: "4 CO" },
    { value: 5, label: "5 HJ" },
    { value: 6, label: "6 UTG" },
];

const ref1 = ref(1); // アクション
const ref2 = ref(1); // 自分のポジション
const ref3 = ref(1); // 相手のポジション
const selectedFile = ref(null);

function onFileChange(event) {
    selectedFile.value = event.target.files[0];
}

async function uploadImage() {
    if (!selectedFile.value) {
        alert("画像ファイルを選択してください");
        return;
    }

    const formData = new FormData();
    formData.append("image", selectedFile.value);
    formData.append("ref1", ref1.value);
    formData.append("ref2", ref2.value);
    formData.append("ref3", ref3.value);

    try {
        const res = await axios.post("/poker", formData, {
            headers: { "Content-Type": "multipart/form-data" },
        });
        alert("アップロード成功！");
        console.log(res.data);
    } catch (err) {
        console.error(err);
        alert("アップロード失敗");
    }
}
</script>
