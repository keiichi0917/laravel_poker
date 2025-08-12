<template>
    <div>
        <!-- レンジ表 + 自分のポジション + 相手のポジション を横並び -->
        <div
            style="
                display: flex;
                align-items: flex-start;
                gap: 24px;
                margin-bottom: 16px;
                flex-wrap: wrap;
            "
        >
            <!-- 左端にレンジ表 -->
            <h2 style="margin: 0; align-self: center">レンジ表</h2>

            <!-- 自分のポジション（ラジオ） -->
            <fieldset
                style="
                    border: 1px solid #ddd;
                    padding: 12px;
                    border-radius: 8px;
                "
            >
                <legend>自分のポジション</legend>
                <label
                    v-for="pos in positionListDesc"
                    :key="'my-' + pos.value"
                    style="
                        margin-right: 12px;
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                    "
                >
                    <input
                        type="radio"
                        name="myPos"
                        :value="pos.value"
                        v-model.number="myPos"
                    />
                    <span>{{ pos.label }}</span>
                </label>
            </fieldset>

            <!-- 相手のポジション（ラジオ） -->
            <fieldset
                style="
                    border: 1px solid #ddd;
                    padding: 12px;
                    border-radius: 8px;
                "
            >
                <legend>相手のポジション</legend>
                <label
                    v-for="pos in positionListDesc"
                    :key="'opp-' + pos.value"
                    style="
                        margin-right: 12px;
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                    "
                >
                    <input
                        type="radio"
                        name="oppPos"
                        :value="pos.value"
                        v-model.number="oppPos"
                    />
                    <span>{{ pos.label }}</span>
                </label>
            </fieldset>
        </div>

        <!-- 画像表示部分 -->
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
                    style="max-width: 680px; height: auto; flex-shrink: 0"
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
import { ref, watch, computed } from "vue";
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

// 表示専用：value の降順（6→1）
const positionListDesc = computed(() =>
    Object.entries(positions)
        .map(([value, label]) => ({ value: Number(value), label }))
        .sort((a, b) => b.value - a.value)
);

const myPos = ref(1);
const oppPos = ref(1);

function actionLabel(ref1) {
    const v = Number(ref1);
    return v === 1 ? "OPEN" : `Facing${v}BET`;
}
function positionLabel(v) {
    return positions[v] ?? "不明";
}
function storageUrl(path) {
    return `/storage/${path}`;
}

async function fetchByPositions() {
    try {
        // ルール: my<opp -> [1,3,5], my>opp -> [1,2,4], equal -> [1]
        let order =
            myPos.value > oppPos.value
                ? [1, 3, 5]
                : myPos.value < oppPos.value
                ? [1, 2, 4]
                : [1];

        // 自分のポジションがBB（1）の場合はOPEN（1）を除外
        if (myPos.value === 1) {
            order = order.filter((v) => v !== 1);
        }

        const qs = new URLSearchParams();
        order.forEach((v) => qs.append("ref1[]", v));
        qs.append("ref2", myPos.value);
        qs.append("ref3", oppPos.value);

        const url = `/images/show?${qs.toString()}`;
        const { data } = await axios.get(url);

        images.value = [...data].sort(
            (a, b) => order.indexOf(a.ref1) - order.indexOf(b.ref1)
        );
    } catch (e) {
        console.error(e);
        images.value = [];
    }
}

// ラジオ変更のたびに即取得（初回も即実行）
watch([myPos, oppPos], fetchByPositions, { immediate: true });
</script>
