// ตัวแก้ไข SGF: คลิกวางหมากบนกระดาน + อัปโหลดไฟล์ .sgf แล้วดึง metadata มาเติมฟอร์ม
import { parseSgf, serializeSgf, boardAt, nextColor, drawBoard, pixelToIntersection } from './sgf';

function initEditor(root) {
    const canvas = root.querySelector('[data-editor-canvas]');
    const counter = root.querySelector('[data-editor=counter]');
    const turnEl = root.querySelector('[data-editor=turn]');
    const fileInput = root.querySelector('[data-sgf-file]');
    const fileName = root.querySelector('[data-editor=filename]');
    const sgfField = document.getElementById('sgf');
    const sizeSelect = document.getElementById('board_size');
    const form = root.closest('form');

    const initial = parseSgf(root.dataset.initialSgf || '');
    const model = {
        size: parseInt(sizeSelect?.value, 10) || initial.size || 19,
        setup: initial.setup,
        moves: initial.moves,
    };
    if (initial.moves.length && initial.size) model.size = initial.size;

    let hover = null;

    const val = (id) => (document.getElementById(id)?.value || '').trim();
    const collectMeta = () => ({
        PB: val('black_player'), BR: val('black_rank'),
        PW: val('white_player'), WR: val('white_rank'),
        RE: val('result'), EV: val('event'), RO: val('round'),
        DT: val('played_on'), PC: val('location'),
    });

    const serialize = () => {
        if (!sgfField) return;
        sgfField.value = model.moves.length || model.setup.length
            ? serializeSgf({ size: model.size, komi: val('komi'), moves: model.moves, setup: model.setup, meta: collectMeta() })
            : '';
    };

    const render = () => {
        const { grid, last } = boardAt(model, model.moves.length);
        const turn = nextColor(model.moves);
        drawBoard(canvas, model.size, grid, { last, hover, hoverColor: turn });
        if (counter) counter.textContent = `${model.moves.length} ตา`;
        if (turnEl) {
            turnEl.innerHTML = turn === 'b'
                ? '<span class="inline-block h-3 w-3 rounded-full bg-ink align-middle"></span> ตาเดินของดำ'
                : '<span class="inline-block h-3 w-3 rounded-full bg-white ring-1 ring-navy-300 align-middle"></span> ตาเดินของขาว';
        }
    };

    const update = () => { render(); serialize(); };

    // วางหมาก (ตรวจ suicide เบื้องต้น: ถ้าวางแล้วหมากตัวเองถูกกินทันที = ผิดกติกา)
    const place = (x, y) => {
        if (x < 0 || y < 0 || x >= model.size || y >= model.size) return;
        const { grid } = boardAt(model, model.moves.length);
        if (grid[y][x]) return; // มีหมากอยู่แล้ว
        const color = nextColor(model.moves);
        const test = { ...model, moves: [...model.moves, { x, y, color }] };
        const after = boardAt(test, test.moves.length).grid;
        if (!after[y][x]) return; // ฆ่าตัวตาย → ไม่อนุญาต
        model.moves.push({ x, y, color });
        update();
    };

    canvas.addEventListener('click', (e) => {
        const [x, y] = pixelToIntersection(canvas, model.size, e.clientX, e.clientY);
        place(x, y);
    });
    canvas.addEventListener('mousemove', (e) => {
        hover = pixelToIntersection(canvas, model.size, e.clientX, e.clientY);
        render();
    });
    canvas.addEventListener('mouseleave', () => { hover = null; render(); });

    root.querySelector('[data-editor=undo]')?.addEventListener('click', () => {
        model.moves.pop();
        update();
    });
    root.querySelector('[data-editor=pass]')?.addEventListener('click', () => {
        model.moves.push({ x: null, y: null, color: nextColor(model.moves) });
        update();
    });
    root.querySelector('[data-editor=clear]')?.addEventListener('click', () => {
        model.moves = [];
        model.setup = [];
        update();
    });

    // เปลี่ยนขนาดกระดาน → ล้างกระดาน (พิกัดเดิมใช้ไม่ได้)
    sizeSelect?.addEventListener('change', () => {
        model.size = parseInt(sizeSelect.value, 10) || 19;
        model.moves = [];
        model.setup = [];
        update();
    });

    // อัปโหลดไฟล์ SGF → parse → เติม metadata + โหลดลงกระดาน
    fileInput?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () => {
            const parsed = parseSgf(String(reader.result || ''));
            model.size = parsed.size;
            model.setup = parsed.setup;
            model.moves = parsed.moves;
            if (sizeSelect && [9, 13, 19].includes(parsed.size)) sizeSelect.value = String(parsed.size);
            fillMeta(parsed.meta);
            if (fileName) fileName.textContent = file.name;
            update();
            window.siamToast?.fire({ icon: 'success', title: `โหลด ${file.name} และดึงข้อมูลแล้ว` });
        };
        reader.readAsText(file);
    });

    // เติมค่าจาก metadata ของ SGF ลงในช่องฟอร์ม
    const fillMeta = (meta) => {
        const set = (id, value) => {
            const el = document.getElementById(id);
            if (!el || value == null || value === '') return;
            el.value = value;
        };
        set('black_player', meta.PB);
        set('black_rank', meta.BR);
        set('white_player', meta.PW);
        set('white_rank', meta.WR);
        set('result', meta.RE);
        if (meta.KM) set('komi', meta.KM);
        set('event', meta.EV);
        set('round', meta.RO);
        set('location', meta.PC);
        if (meta.DT) {
            const iso = String(meta.DT).match(/\d{4}-\d{2}-\d{2}/);
            if (iso) set('played_on', iso[0]);
        }
    };

    // ก่อนส่งฟอร์ม → อัปเดต SGF ให้มี metadata ล่าสุด
    form?.addEventListener('submit', serialize);

    window.addEventListener('resize', render);
    update();
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-sgf-editor]').forEach(initEditor);
});
