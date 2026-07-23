// Alpine component: ค้นหาผู้เล่นที่มีอยู่ในระบบ (autocomplete) + ปุ่มเพิ่มผู้เล่นใหม่
// ใช้กับช่องชื่อผู้เล่นในหน้าลงเกม — เลือกผู้เล่นเดิมแล้วดึงระดับฝีมือมาให้ และลิงก์กับโปรไฟล์เดิม
export default function registerPlayerSearch(Alpine) {
    Alpine.data('playerSearch', (rankTargetId = null) => ({
        open: false,
        loading: false,
        results: [],
        timer: null,

        get query() {
            return (this.$refs.input?.value || '').trim();
        },

        rankField() {
            return rankTargetId ? document.getElementById(rankTargetId) : null;
        },

        // ล็อก/ปลดล็อกช่องระดับ (readonly + สีเทา) — ค่ายังถูกส่งไปบันทึกได้
        setRankLocked(locked) {
            const rt = this.rankField();
            if (!rt) return;
            rt.readOnly = locked;
            rt.classList.toggle('rank-locked', locked);
            rt.title = locked ? 'ระดับดึงจากโปรไฟล์ผู้เล่น — แก้ไขได้ที่หน้าโปรไฟล์นักเล่น' : '';
        },

        onInput() {
            // พิมพ์ชื่อใหม่ = ยังไม่ได้เลือกผู้เล่นเดิม → ปลดล็อกช่องระดับ
            this.setRankLocked(false);
            this.open = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.fetchResults(), 250);
        },

        async fetchResults() {
            const q = this.query;
            if (!q) { this.results = []; this.open = false; return; }
            this.loading = true;
            try {
                const res = await fetch(`/players/search?q=${encodeURIComponent(q)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                this.results = await res.json();
            } catch (e) {
                this.results = [];
            }
            this.loading = false;
        },

        choose(p) {
            this.$refs.input.value = p.name;
            const rt = this.rankField();
            if (rt) {
                if (p.rank) rt.value = p.rank;
                // ผู้เล่นที่มีอยู่แล้ว → ล็อกช่องระดับ (แก้ที่โปรไฟล์นักเล่นแทน)
                this.setRankLocked(true);
            }
            this.results = [];
            this.open = false;
        },

        addNew() {
            // ใช้ชื่อที่พิมพ์เป็นผู้เล่นใหม่ (คงค่าที่พิมพ์ไว้)
            this.open = false;
        },

        get showAdd() {
            return !this.loading && this.query !== '' && this.results.length === 0;
        },
    }));
}
