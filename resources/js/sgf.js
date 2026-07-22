// โมดูลกลางสำหรับ SGF: parse / serialize / คำนวณกระดาน / วาดกระดาน
// ใช้ร่วมกันระหว่างตัวแสดงผล (goban.js) และตัวแก้ไข (sgf-editor.js)

export function sgfCoordToXY(str) {
    if (!str || str.length < 2) return null; // pass
    return [str.charCodeAt(0) - 97, str.charCodeAt(1) - 97];
}

export function xyToSgf(x, y) {
    return String.fromCharCode(97 + x) + String.fromCharCode(97 + y);
}

function escapeSgf(v) {
    return String(v).replace(/([\]\\:])/g, '\\$1');
}

// property ที่ถือเป็น metadata ของเกม
const META_KEYS = ['PB', 'PW', 'BR', 'WR', 'RE', 'KM', 'EV', 'DT', 'PC', 'RO', 'HA', 'GN'];

export function parseSgf(sgf) {
    let size = 19;
    const setup = [];      // {x,y,color}
    const moves = [];      // {x,y,color,comment} (x/y = null คือ pass)
    const meta = {};

    const re = /([A-Z]{1,2})((?:\[(?:\\.|[^\]])*\])+)/g;
    const nodes = String(sgf || '').split(';');
    let m;
    for (const node of nodes) {
        re.lastIndex = 0;
        while ((m = re.exec(node)) !== null) {
            const key = m[1];
            const vals = [];
            const vre = /\[((?:\\.|[^\]])*)\]/g;
            let vm;
            while ((vm = vre.exec(m[2])) !== null) {
                vals.push(vm[1].replace(/\\(.)/g, '$1'));
            }
            if (key === 'SZ') size = parseInt(vals[0], 10) || 19;
            else if (key === 'AB') vals.forEach(v => { const c = sgfCoordToXY(v); if (c) setup.push({ x: c[0], y: c[1], color: 'b' }); });
            else if (key === 'AW') vals.forEach(v => { const c = sgfCoordToXY(v); if (c) setup.push({ x: c[0], y: c[1], color: 'w' }); });
            else if (key === 'B' || key === 'W') {
                const c = sgfCoordToXY(vals[0]);
                moves.push({ x: c ? c[0] : null, y: c ? c[1] : null, color: key.toLowerCase() });
            } else if (key === 'C' && moves.length) {
                moves[moves.length - 1].comment = vals[0];
            } else if (META_KEYS.includes(key)) {
                meta[key] = vals[0];
            }
        }
    }
    return { size, setup, moves, meta };
}

// สร้างข้อความ SGF จากโมเดล + metadata
export function serializeSgf({ size = 19, komi = null, moves = [], setup = [], meta = {} }) {
    let s = `(;GM[1]FF[4]CA[UTF-8]AP[SiamGoDB]SZ[${size}]`;
    if (komi !== null && komi !== '' && !Number.isNaN(Number(komi))) s += `KM[${komi}]`;
    for (const k of ['PB', 'BR', 'PW', 'WR', 'RE', 'EV', 'RO', 'DT', 'PC', 'HA']) {
        if (meta[k] !== undefined && meta[k] !== null && meta[k] !== '') s += `${k}[${escapeSgf(meta[k])}]`;
    }
    const ab = setup.filter(p => p.color === 'b').map(p => `[${xyToSgf(p.x, p.y)}]`).join('');
    const aw = setup.filter(p => p.color === 'w').map(p => `[${xyToSgf(p.x, p.y)}]`).join('');
    if (ab) s += `AB${ab}`;
    if (aw) s += `AW${aw}`;
    for (const mv of moves) {
        s += mv.x === null ? `;${mv.color.toUpperCase()}[]` : `;${mv.color.toUpperCase()}[${xyToSgf(mv.x, mv.y)}]`;
    }
    return s + ')';
}

export function nextColor(moves) {
    if (!moves.length) return 'b';
    return moves[moves.length - 1].color === 'b' ? 'w' : 'b';
}

// คำนวณสถานะกระดานถึงตาที่ n (จับกินหมากตามกติกา)
export function boardAt({ size, setup = [], moves = [] }, n) {
    const grid = Array.from({ length: size }, () => new Array(size).fill(0)); // 0 ว่าง, 1 ดำ, 2 ขาว
    setup.forEach(s => { grid[s.y][s.x] = s.color === 'b' ? 1 : 2; });

    let last = null;
    const removeDead = (color) => {
        const opp = color === 1 ? 2 : 1;
        const visited = Array.from({ length: size }, () => new Array(size).fill(false));
        const groupHasLiberty = (sx, sy) => {
            const stack = [[sx, sy]];
            const group = [];
            const seen = Array.from({ length: size }, () => new Array(size).fill(false));
            let lib = false;
            while (stack.length) {
                const [x, y] = stack.pop();
                if (x < 0 || y < 0 || x >= size || y >= size || seen[y][x]) continue;
                seen[y][x] = true;
                if (grid[y][x] === 0) { lib = true; continue; }
                if (grid[y][x] !== opp) continue;
                group.push([x, y]);
                stack.push([x + 1, y], [x - 1, y], [x, y + 1], [x, y - 1]);
            }
            return { lib, group };
        };
        for (let y = 0; y < size; y++) for (let x = 0; x < size; x++) {
            if (grid[y][x] === opp && !visited[y][x]) {
                const { lib, group } = groupHasLiberty(x, y);
                group.forEach(([gx, gy]) => (visited[gy][gx] = true));
                if (!lib) group.forEach(([gx, gy]) => (grid[gy][gx] = 0));
            }
        }
    };

    for (let i = 0; i < n && i < moves.length; i++) {
        const mv = moves[i];
        if (mv.x === null) { last = null; continue; }
        const c = mv.color === 'b' ? 1 : 2;
        grid[mv.y][mv.x] = c;
        removeDead(c);
        last = [mv.x, mv.y];
    }
    return { grid, last };
}

// วาดกระดานลง canvas
export function drawBoard(canvas, size, grid, { last = null, hover = null, hoverColor = 'b' } = {}) {
    const ctx = canvas.getContext('2d');
    const dpr = window.devicePixelRatio || 1;
    const px = canvas.clientWidth;
    if (!px) return;
    canvas.width = px * dpr;
    canvas.height = px * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    const pad = px * 0.045;
    const cell = (px - pad * 2) / (size - 1);
    const pos = (i) => pad + i * cell;

    ctx.fillStyle = '#e7b96f';
    ctx.fillRect(0, 0, px, px);

    ctx.strokeStyle = 'rgba(91,58,18,0.85)';
    ctx.lineWidth = 1;
    ctx.beginPath();
    for (let i = 0; i < size; i++) {
        ctx.moveTo(pos(0), pos(i)); ctx.lineTo(pos(size - 1), pos(i));
        ctx.moveTo(pos(i), pos(0)); ctx.lineTo(pos(i), pos(size - 1));
    }
    ctx.stroke();

    const stars = size === 19 ? [3, 9, 15] : size === 13 ? [3, 6, 9] : size === 9 ? [2, 4, 6] : [];
    ctx.fillStyle = 'rgba(91,58,18,0.9)';
    stars.forEach(sx => stars.forEach(sy => { ctx.beginPath(); ctx.arc(pos(sx), pos(sy), cell * 0.09, 0, 7); ctx.fill(); }));

    const r = cell * 0.46;
    for (let y = 0; y < size; y++) for (let x = 0; x < size; x++) {
        if (!grid[y][x]) continue;
        ctx.beginPath(); ctx.arc(pos(x), pos(y), r, 0, 7);
        if (grid[y][x] === 1) { ctx.fillStyle = '#191e23'; ctx.fill(); }
        else { ctx.fillStyle = '#fbfbf9'; ctx.fill(); ctx.strokeStyle = 'rgba(120,80,20,0.6)'; ctx.lineWidth = 1; ctx.stroke(); }
    }

    if (last && grid[last[1]] && grid[last[1]][last[0]]) {
        ctx.beginPath(); ctx.arc(pos(last[0]), pos(last[1]), r * 0.42, 0, 7);
        ctx.strokeStyle = grid[last[1]][last[0]] === 1 ? '#ffb600' : '#ea0c42';
        ctx.lineWidth = 2; ctx.stroke();
    }

    if (hover) {
        const [hx, hy] = hover;
        if (hx >= 0 && hy >= 0 && hx < size && hy < size && !grid[hy][hx]) {
            ctx.globalAlpha = 0.4;
            ctx.beginPath(); ctx.arc(pos(hx), pos(hy), r, 0, 7);
            ctx.fillStyle = hoverColor === 'b' ? '#191e23' : '#fbfbf9';
            ctx.fill();
            ctx.globalAlpha = 1;
        }
    }
}

// แปลงพิกัดเมาส์ → ช่องตัดบนกระดาน
export function pixelToIntersection(canvas, size, clientX, clientY) {
    const rect = canvas.getBoundingClientRect();
    const px = canvas.clientWidth;
    const pad = px * 0.045;
    const cell = (px - pad * 2) / (size - 1);
    return [
        Math.round((clientX - rect.left - pad) / cell),
        Math.round((clientY - rect.top - pad) / cell),
    ];
}
