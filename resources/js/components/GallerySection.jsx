import { useMemo, useRef, useState } from 'react';
import { motion } from 'framer-motion';

function SlotCard({ item, pos, isActive }) {
  const rotate = pos === 0 ? 0 : pos * 30;
  const scale = pos === 0 ? 1.15 : 0.88;
  const translateX = pos * 220;
  const translateY = pos === 0 ? 24 : 0;
  const translateZ = pos === 0 ? 0 : (Math.abs(pos) === 1 ? -40 : -80);
  const zIndex = 20 - Math.abs(pos);
  const opacity = 1 - Math.abs(pos) * 0.18;

  const src = item?.src || '/storage/images/dummy.png';
  const title = item?.title || 'Untitled';
  const desc = item?.desc || '';

  return (
    <div className="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2" style={{ zIndex }}>
      <motion.div
        className="will-change-transform"
        style={{ transformOrigin: 'center', transformStyle: 'preserve-3d' }}
        animate={{ x: translateX, y: translateY, z: translateZ, opacity, rotateY: rotate, scale }}
        transition={{ duration: 0.5, ease: [0.4, 0.0, 0.2, 1] }}
      >
        <div className="relative rounded-[28px] overflow-hidden shadow-[0_20px_60px_rgba(0,0,0,0.28)] ring-1 ring-white/20 bg-white/5 backdrop-blur-xl">
          <img
            src={src}
            alt={title}
            className="w-[180px] h-[260px] sm:w-[220px] sm:h-[320px] md:w-[280px] md:h-[380px] object-cover"
          />
          {isActive && (
            <div className="pointer-events-none absolute inset-0 flex flex-col justify-between">
              <div className="px-4 pt-3 flex justify-center">
                <div className="inline-flex items-center gap-2 rounded-full bg-black/35 backdrop-blur-md px-4 py-1 border border-white/20 text-[10px] uppercase tracking-[0.24em] text-white/80">
                  <span className="w-2 h-2 rounded-full bg-emerald-400" />
                  <span>Art Museum</span>
                </div>
              </div>
              <div className="px-4 pb-4">
                <div className="rounded-2xl bg-black/65 backdrop-blur-md border border-white/15 px-4 py-3 shadow-[0_14px_35px_rgba(0,0,0,0.55)]">
                  <div className="text-xs text-white/80 mb-1">
                    {item?.author || 'Art Museum'}
                  </div>
                  <div className="text-sm md:text-base font-semibold text-white line-clamp-1">
                    {title}
                  </div>
                  {desc && (
                    <div className="mt-1 text-[11px] md:text-sm text-white/80 line-clamp-2">
                      {desc}
                    </div>
                  )}
                </div>
              </div>
            </div>
          )}
        </div>
      </motion.div>
    </div>
  );
}

export default function GallerySection({ items = [] }) {
  const [idx, setIdx] = useState(0);
  const touchRef = useRef({ x: 0, y: 0, active: false });

  // Ensure 5 items by cycling/duplicating
  const five = useMemo(() => {
    const base = items.length ? items : [
      { src: '/storage/images/dummy.png', title: 'Gallery', author: 'Art Museum' },
    ];
    const out = [];
    for (let i = 0; i < 5; i++) out.push(base[i % base.length]);
    return out;
  }, [items]);

  function next() { setIdx((v) => (v + 1) % five.length); }
  function prev() { setIdx((v) => (v - 1 + five.length) % five.length); }

  // Positions for 5 slots mapped around center
  const order = [-2, -1, 0, 1, 2];
  const active = five[idx] || {};

  return (
    <div className="relative">
      <div className="mx-auto mb-6 flex flex-col items-center gap-3">
        <span className="inline-flex items-center gap-2 rounded-full bg-gray-900 text-white px-4 py-1 text-[11px] uppercase tracking-[0.24em]">
          <span className="w-1.5 h-1.5 rounded-full bg-emerald-400" />
          <span>Art Museum</span>
        </span>
        <div className="text-center">
          <h3 className="text-2xl md:text-3xl font-semibold text-gray-900">{active.title || 'Untitled'}</h3>
          <p className="mt-1 text-sm text-gray-500">{active.author || 'Art Museum'}</p>
        </div>
      </div>

      <div
        className="relative h-[320px] sm:h-[380px] md:h-[440px] flex items-center justify-center"
        style={{ perspective: 1000, transformStyle: 'preserve-3d' }}
        onTouchStart={(e) => { touchRef.current = { x: e.touches[0].clientX, y: e.touches[0].clientY, active: true }; }}
        onTouchEnd={(e) => { if (!touchRef.current.active) return; const dx = (e.changedTouches[0].clientX - touchRef.current.x); touchRef.current.active = false; if (Math.abs(dx) < 30) return; if (dx < 0) next(); else prev(); }}
      >
        <div className="relative w-full flex items-center justify-center" style={{ height: '100%', transformStyle: 'preserve-3d' }}>
          {order.map((slot, i) => {
            const item = five[(idx + i) % five.length];
            return (
              <SlotCard
                key={`${i}-${item.src || i}`}
                item={item}
                pos={slot}
                isActive={slot === 0}
              />
            );
          })}
        </div>
      </div>

      <div className="mt-8 flex items-center justify-center gap-3">
        <button aria-label="Prev" onClick={prev}
          className="w-10 h-10 rounded-full bg-white shadow-md hover:shadow-lg transition grid place-items-center">◀</button>
        <button aria-label="Next" onClick={next}
          className="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 text-white shadow-md hover:shadow-lg transition grid place-items-center">▶</button>
      </div>
    </div>
  );
}
