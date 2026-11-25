-- Copyright (C) 2026		Nicolas SILOBRE				<contact@ns-info.fr>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.
--
-- This program is distributed in the hope that it will be useful,
-- but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
-- GNU General Public License for more details.
--
-- You should have received a copy of the GNU General Public License
-- along with this program.  If not, see https://www.gnu.org/licenses/.


-- BEGIN MODULEBUILDER INDEXES
ALTER TABLE llx_nsmultismtp_smtpprofile ADD INDEX idx_nsmultismtp_smtpprofile_rowid (rowid);
ALTER TABLE llx_nsmultismtp_smtpprofile ADD UNIQUE INDEX uk_nsmultismtp_smtpprofile_ref (ref, entity);
ALTER TABLE llx_nsmultismtp_smtpprofile ADD INDEX idx_nsmultismtp_smtpprofile_status (status);
ALTER TABLE llx_nsmultismtp_smtpprofile ADD INDEX idx_nsmultismtp_smtpprofile_fk_user (fk_user);
ALTER TABLE llx_nsmultismtp_smtpprofile ADD INDEX idx_nsmultismtp_smtpprofile_provider (provider);
ALTER TABLE llx_nsmultismtp_smtpprofile ADD INDEX idx_nsmultismtp_smtpprofile_from_email (from_email);
ALTER TABLE llx_nsmultismtp_smtpprofile ADD INDEX idx_nsmultismtp_smtpprofile_entity (entity);
-- END MODULEBUILDER INDEXES

--ALTER TABLE llx_nsmultismtp_smtpprofile ADD UNIQUE INDEX uk_nsmultismtp_smtpprofile_fieldxy(fieldx, fieldy);

--ALTER TABLE llx_nsmultismtp_smtpprofile ADD CONSTRAINT llx_nsmultismtp_smtpprofile_fk_field FOREIGN KEY (fk_field) REFERENCES llx_nsmultismtp_myotherobject(rowid);
