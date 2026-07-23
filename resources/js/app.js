

import '@fortawesome/fontawesome-free/css/all.min.css';

import './loader';

import Alpine from 'alpinejs';

import './goban';
import './sgf-editor';
import './alerts';
import './live-search';
import registerPlayerSearch from './player-search';

window.Alpine = Alpine;

registerPlayerSearch(Alpine);

Alpine.start();
