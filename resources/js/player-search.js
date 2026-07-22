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

        onInput() {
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
            if (rankTargetId && p.rank) {
                const rt = document.getElementById(rankTargetId);
                if (rt) rt.value = p.rank;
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
