import { useEffect, useState } from 'react';

const activeLayers: symbol[] = [];

/**
 * Returns the stack depth of an open dialog. Nested dialogs (for example a
 * Modal opened from a Sheet, or a SelectSheet inside that Modal) get a higher
 * depth so each newer layer renders above the previous one.
 */
export function useDialogLayer(open: boolean): number {
  const [depth, setDepth] = useState(() => (open ? activeLayers.length + 1 : 0));

  useEffect(() => {
    if (!open) {
      setDepth(0);
      return;
    }

    const token = Symbol('dialog-layer');
    activeLayers.push(token);
    setDepth(activeLayers.length);

    return () => {
      const index = activeLayers.indexOf(token);
      if (index !== -1) activeLayers.splice(index, 1);
    };
  }, [open]);

  return depth;
}

export function dialogZIndex(depth: number): { backdrop: number; popup: number } {
  const layer = Math.max(depth, 1);
  const backdrop = 70 + (layer - 1) * 20;
  return { backdrop, popup: backdrop + 1 };
}
