// ตัวแสดงกระดานหมากล้อมจากไฟล์ SGF (main line)
import { parseSgf, boardAt, drawBoard } from './sgf';

function initViewer(root) {
    const parsed = parseSgf(root.dataset.sgf || '');
    const total = parsed.moves.length;
    const canvas = root.querySelector('canvas');
    const commentBox = root.querySelector('[data-role=comment]');
    const counter = root.querySelector('[data-role=counter]');
    let cur = total; // เริ่มที่ตาสุดท้าย

    const draw = () => {
        const { grid, last } = boardAt(parsed, cur);
        drawBoard(canvas, parsed.size, grid, { last });

        if (counter) counter.textContent = `ตาที่ ${cur} / ${total}`;
        const cm = cur > 0 && parsed.moves[cur - 1] ? parsed.moves[cur - 1].comment : '';
        if (commentBox) {
            commentBox.textContent = cm || '';
            commentBox.classList.toggle('hidden', !cm);
        }
    };

    const go = (n) => { cur = Math.max(0, Math.min(total, n)); draw(); };
    root.querySelector('[data-nav=first]')?.addEventListener('click', () => go(0));
    root.querySelector('[data-nav=prev]')?.addEventListener('click', () => go(cur - 1));
    root.querySelector('[data-nav=next]')?.addEventListener('click', () => go(cur + 1));
    root.querySelector('[data-nav=last]')?.addEventListener('click', () => go(total));
    root.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') go(cur - 1);
        if (e.key === 'ArrowRight') go(cur + 1);
    });
    window.addEventListener('resize', draw);
    draw();
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-goban]').forEach(initViewer);
});
