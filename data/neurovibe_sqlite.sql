-- neurovibe SQLite schema + seed (v2)
-- Generated from app.js and aligned with ERD: STATES, EMOTIONS, EMOTION_WEIGHTS, MARKERS, SUGGESTIONS
PRAGMA foreign_keys = ON;
-- DROP TABLE IF EXISTS suggestions;
-- DROP TABLE IF EXISTS markers;
-- DROP TABLE IF EXISTS emotion_weights;
-- DROP TABLE IF EXISTS emotions;
-- DROP TABLE IF EXISTS states;

CREATE TABLE IF NOT EXISTS states (
  code  TEXT PRIMARY KEY,          -- 'ventral' | 'sympathique' | 'dorsal'
  label TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS emotions (
  id    TEXT PRIMARY KEY,          -- e.g. 'colere'
  label TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS emotion_weights (
  emotion_id TEXT NOT NULL,
  state_code TEXT NOT NULL,
  weight     REAL NOT NULL CHECK(weight BETWEEN 0.0 AND 1.0),
  PRIMARY KEY (emotion_id, state_code),
  FOREIGN KEY (emotion_id) REFERENCES emotions(id) ON DELETE CASCADE,
  FOREIGN KEY (state_code) REFERENCES states(code) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS markers (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  state_code TEXT NOT NULL,
  text       TEXT NOT NULL,
  sort_order INTEGER NOT NULL DEFAULT 0,
  FOREIGN KEY (state_code) REFERENCES states(code) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_markers_state ON markers(state_code, sort_order, id);


CREATE TABLE IF NOT EXISTS suggestions (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  state_code TEXT NOT NULL,
  text       TEXT NOT NULL,
  sort_order INTEGER NOT NULL DEFAULT 0,
  FOREIGN KEY (state_code) REFERENCES states(code) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_suggestions_state ON suggestions(state_code, sort_order, id);


CREATE TRIGGER IF NOT EXISTS trg_weights_sum_check
AFTER INSERT ON emotion_weights
BEGIN
  SELECT CASE
    WHEN (SELECT COUNT(*) FROM emotion_weights WHERE emotion_id = NEW.emotion_id) = 3
     AND ABS((SELECT SUM(weight) FROM emotion_weights WHERE emotion_id = NEW.emotion_id) - 1.0) > 0.001
    THEN RAISE(ABORT, 'weights sum not close to 1.0')
  END;
END;

CREATE TRIGGER IF NOT EXISTS trg_weights_sum_check_upd
AFTER UPDATE ON emotion_weights
BEGIN
  SELECT CASE
    WHEN (SELECT COUNT(*) FROM emotion_weights WHERE emotion_id = NEW.emotion_id) = 3
     AND ABS((SELECT SUM(weight) FROM emotion_weights WHERE emotion_id = NEW.emotion_id) - 1.0) > 0.001
    THEN RAISE(ABORT, 'weights sum not close to 1.0')
  END;
END;

-- Seed states
INSERT OR IGNORE INTO states(code,label) VALUES('ventral','Ventral');
INSERT OR IGNORE INTO states(code,label) VALUES('sympathique','Sympathique');
INSERT OR IGNORE INTO states(code,label) VALUES('dorsal','Dorsal');

-- Seed emotions
INSERT OR REPLACE INTO emotions(id,label) VALUES('calme','Calme / en sécurité');
INSERT OR REPLACE INTO emotions(id,label) VALUES('curieux','Curieux / ouvert');
INSERT OR REPLACE INTO emotions(id,label) VALUES('inquiet','Inquiet / préoccupé');
INSERT OR REPLACE INTO emotions(id,label) VALUES('irrite','Irrité');
INSERT OR REPLACE INTO emotions(id,label) VALUES('colere','En colère');
INSERT OR REPLACE INTO emotions(id,label) VALUES('panique','Paniqué');
INSERT OR REPLACE INTO emotions(id,label) VALUES('evitement','Évitement');
INSERT OR REPLACE INTO emotions(id,label) VALUES('engourdi','Engourdi / vidé');
INSERT OR REPLACE INTO emotions(id,label) VALUES('honte','Honte / repli');
INSERT OR REPLACE INTO emotions(id,label) VALUES('isolement','Isolement');
INSERT OR REPLACE INTO emotions(id,label) VALUES('agitation','Agitation motrice');
INSERT OR REPLACE INTO emotions(id,label) VALUES('tristesse','Tristesse lourde');

-- Seed emotion_weights
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('calme','ventral',0.9);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('calme','sympathique',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('calme','dorsal',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('curieux','ventral',0.85);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('curieux','sympathique',0.1);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('curieux','dorsal',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('inquiet','ventral',0.1);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('inquiet','sympathique',0.8);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('inquiet','dorsal',0.1);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('irrite','ventral',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('irrite','sympathique',0.9);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('irrite','dorsal',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('colere','ventral',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('colere','sympathique',0.95);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('colere','dorsal',0.0);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('panique','ventral',0.0);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('panique','sympathique',0.9);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('panique','dorsal',0.1);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('evitement','ventral',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('evitement','sympathique',0.25);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('evitement','dorsal',0.7);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('engourdi','ventral',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('engourdi','sympathique',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('engourdi','dorsal',0.9);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('honte','ventral',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('honte','sympathique',0.2);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('honte','dorsal',0.75);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('isolement','ventral',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('isolement','sympathique',0.15);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('isolement','dorsal',0.8);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('agitation','ventral',0.05);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('agitation','sympathique',0.85);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('agitation','dorsal',0.1);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('tristesse','ventral',0.1);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('tristesse','sympathique',0.2);
INSERT OR REPLACE INTO emotion_weights(emotion_id,state_code,weight) VALUES('tristesse','dorsal',0.7);

-- Seed markers
INSERT INTO markers(state_code,text,sort_order) VALUES('ventral','Respiration régulière',1);
INSERT INTO markers(state_code,text,sort_order) VALUES('ventral','Posture ouverte',2);
INSERT INTO markers(state_code,text,sort_order) VALUES('ventral','Regard souple',3);
INSERT INTO markers(state_code,text,sort_order) VALUES('ventral','Pensées claires',4);
INSERT INTO markers(state_code,text,sort_order) VALUES('sympathique','Cœur rapide',1);
INSERT INTO markers(state_code,text,sort_order) VALUES('sympathique','Tension musculaire',2);
INSERT INTO markers(state_code,text,sort_order) VALUES('sympathique','Respiration haute',3);
INSERT INTO markers(state_code,text,sort_order) VALUES('sympathique','Pensées urgentes',4);
INSERT INTO markers(state_code,text,sort_order) VALUES('dorsal','Lourdeur/fatigue',1);
INSERT INTO markers(state_code,text,sort_order) VALUES('dorsal','Hypotonie',2);
INSERT INTO markers(state_code,text,sort_order) VALUES('dorsal','Regard fuyant',3);
INSERT INTO markers(state_code,text,sort_order) VALUES('dorsal','Pensées ralenties',4);

-- Seed suggestions
INSERT INTO suggestions(state_code,text,sort_order) VALUES('ventral','Renforcer le lien social (appeler un proche, sourire, contact visuel).',1);
INSERT INTO suggestions(state_code,text,sort_order) VALUES('ventral','Respiration tranquille nasale (6 cycles/min) pour ancrer la sécurité.',2);
INSERT INTO suggestions(state_code,text,sort_order) VALUES('ventral','Micro-étirement + mouvement doux (balancement, marche lente).',3);
INSERT INTO suggestions(state_code,text,sort_order) VALUES('ventral','Exprimer la gratitude / noter 3 éléments ressources.',4);
INSERT INTO suggestions(state_code,text,sort_order) VALUES('sympathique','Cohérence cardiaque 4-6 (inspire 4s / expire 6s, 5 min).',1);
INSERT INTO suggestions(state_code,text,sort_order) VALUES('sympathique','Décharger l’activation: 30–90s de marche rapide ou secouer les mains/jambes.',2);
INSERT INTO suggestions(state_code,text,sort_order) VALUES('sympathique','Exercice d’orientation: nommer 5 choses que tu vois, 4 que tu touches, 3 que tu entends…',3);
INSERT INTO suggestions(state_code,text,sort_order) VALUES('sympathique','Allonger l’expiration (2x plus longue que l’inspiration).',4);
INSERT INTO suggestions(state_code,text,sort_order) VALUES('dorsal','Stimulation douce: étirement chat/vache, tapotements légers des bras/jambes.',1);
INSERT INTO suggestions(state_code,text,sort_order) VALUES('dorsal','Contact social sûr (voix chaleureuse, message vocal) ou présence d’un animal.',2);
INSERT INTO suggestions(state_code,text,sort_order) VALUES('dorsal','Lumière + son doux (playlist vivifiante), boire une boisson tiède.',3);
INSERT INTO suggestions(state_code,text,sort_order) VALUES('dorsal','Micro-objectif: une action simple < 2 min (démarrer la douche, ouvrir la fenêtre).',4);