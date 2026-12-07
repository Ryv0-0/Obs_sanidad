-- Align saved forms with the completed status. In-progress local drafts are stored separately.
UPDATE actas_inspeccion
SET estado = 'completada'
WHERE estado = 'borrador';
