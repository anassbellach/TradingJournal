<template>
    <div class="w-full h-full">
        <svg ref="chart" class="w-full h-full"></svg>
    </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import * as d3 from 'd3';

const props = defineProps({
    winning: {
        type: Number,
        required: true
    },
    losing: {
        type: Number,
        required: true
    },
    breakEven: {
        type: Number,
        required: true
    }
});

const chart = ref(null);

const drawChart = () => {
    if (!chart.value) return;

    d3.select(chart.value).selectAll("*").remove();

    const svg = d3.select(chart.value);
    const margin = { top: 20, right: 20, bottom: 30, left: 50 };
    const width = chart.value.clientWidth - margin.left - margin.right;
    const height = chart.value.clientHeight - margin.top - margin.bottom;

    const g = svg.append("g")
        .attr("transform", `translate(${margin.left},${margin.top})`);

    const data = [
        { label: "Win", value: props.winning, color: "#16a34a" },
        { label: "Loss", value: props.losing, color: "#dc2626" },
        { label: "Break Even", value: props.breakEven, color: "#9ca3af" }
    ];

    const x = d3.scaleBand()
        .domain(data.map(d => d.label))
        .range([0, width])
        .padding(0.3);

    const y = d3.scaleLinear()
        .domain([0, d3.max(data, d => d.value)])
        .range([height, 0]);

    // Axes
    g.append("g")
        .attr("transform", `translate(0,${height})`)
        .call(d3.axisBottom(x));

    g.append("g")
        .call(d3.axisLeft(y).ticks(5));

    // Bars
    g.selectAll(".bar")
        .data(data)
        .enter()
        .append("rect")
        .attr("class", "bar")
        .attr("x", d => x(d.label))
        .attr("width", x.bandwidth())
        .attr("y", d => y(d.value))
        .attr("height", d => height - y(d.value))
        .attr("fill", d => d.color);

    // Labels
    g.selectAll(".label")
        .data(data)
        .enter()
        .append("text")
        .attr("class", "label")
        .attr("x", d => x(d.label) + x.bandwidth() / 2)
        .attr("y", d => y(d.value) - 5)
        .attr("text-anchor", "middle")
        .text(d => d.value);
};

onMounted(() => {
    drawChart();
    window.addEventListener('resize', drawChart);
});

watch(
    () => [props.winning, props.losing, props.breakEven],
    drawChart
);
</script>
