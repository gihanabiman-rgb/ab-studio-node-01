/** Legacy `.btn-spinner` — admin.css */
export function Spinner({ className = "" }: { className?: string }) {
  return (
    <span
      className={`inline-block h-5 w-5 animate-spin-legacy rounded-full border-2 border-white/30 border-t-white ${className}`}
      aria-hidden
    />
  );
}
