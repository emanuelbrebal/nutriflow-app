import { token } from "@/lib/tokens"
export { default as ChartCrosshair } from "./ChartCrosshair.vue"
export { default as ChartLegend } from "./ChartLegend.vue"
export { default as ChartSingleTooltip } from "./ChartSingleTooltip.vue"
export { default as ChartTooltip } from "./ChartTooltip.vue"

export function defaultColors(count: number = 3) {
  const paleta = ['menta', 'floresta', 'proteina', 'gordura', 'agua'] as const
  return Array.from({ length: count }, (_, i) => token(paleta[i % paleta.length]))
}

export * from "./interface"
