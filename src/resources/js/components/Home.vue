<template>
    <div>
        <h2>レンジ表</h2>

        <div
            style="
                display: flex;
                gap: 12px;
                align-items: center;
                margin-bottom: 12px;
            "
        >
            <label>
                自分のポジション
                <select v-model.number="myPos">
                    <option
                        v-for="(label, v) in positions"
                        :key="'my-' + v"
                        :value="Number(v)"
                    >
                        {{ v }} ({{ label }})
                    </option>
                </select>
            </label>

            <label>
                相手のポジション
                <select v-model.number="oppPos">
                    <option
                        v-for="(label, v) in positions"
                        :key="'opp-' + v"
                        :value="Number(v)"
                    >
                        {{ v }} ({{ label }})
                    </option>
                </select>
            </label>

            <button @click="fetchByPositions">決定</button>
        </div>

        <div v-if="images.length">
            <div
                v-for="img in images"
                :key="img.id"
                style="
                    display: flex;
                    gap: 16px;
                    align-items: flex-start;
                    margin-bottom: 20px;
                    border: 1px solid #ccc;
                    padding: 10px;
                "
            >
                <img
                    :src="storageUrl(img.path)"
                    :alt="`${actionLabel(img.ref1)}`"
                    style="max-width: 800px; height: auto"
                />
                <div>
                    <p>アクション: {{ actionLabel(img.ref1) }}</p>
                    <p>自分のポジション: {{ positionLabel(img.ref2) }}</p>
                    <p>相手のポジション: {{ positionLabel(img.ref3) }}</p>
                </div>
            </div>
        </div>
        <div v-else>該当する画像がありません。</div>
    </div>
</template>

<script setup>
import { ref } from "vue";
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

const myPos = ref(1);
const oppPos = ref(1);

function actionLabel(ref1) {
    const v = Number(ref1);
    return v === 1 ? "OPEN" : `Facing${v}BET`;
}
function positionLabel(v) {
    return `${v} (${positions[v] ?? "不明"})`;
}

// 画像の公開は storage:link 済み前提
function storageUrl(path) {
    // そのまま相対でOK（Viteのプロキシを設定していない場合は、下コメントのAPI_ORIGIN版を使用）
    return `/storage/${path}`;
}

async function fetchByPositions() {
    try {
        // 1) 返すべき ref1 をフロントで決める
        const ref1s =
            myPos.value > oppPos.value
                ? [1, 3, 5]
                : myPos.value < oppPos.value
                ? [1, 2, 4]
                : [1]; // 同値は OPEN のみ

        // 2) show にクエリで渡す（ref1[] を繰り返しで付与）
        const qs = new URLSearchParams();
        ref1s.forEach((v) => qs.append("ref1[]", v));
        qs.append("ref2", myPos.value);
        qs.append("ref3", oppPos.value);

        // ★ここを追加：実際に叩くURLをログに出す
        const url = `/images/show?${qs.toString()}`;
        console.log("GET", url); // 例: /images/show?ref1[]=1&ref1[]=3&ref1[]=5&ref2=1&ref3=6

        // 3) リクエスト実行
        const { data } = await axios.get(url);
        console.log("RESULT", data); // 返ってきた配列も見ておくと便利
        images.value = data;
    } catch (e) {
        console.error(e);
        images.value = [];
        alert("画像取得に失敗しました");
    }
}
</script>
