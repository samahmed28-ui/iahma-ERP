-- Purpose: Add non-unique indexes for common lookups (CKTID, PO, invoice, dates).
-- Preconditions: Tables exist. Safe on historical data (no FKs).
-- Backup warning: Take a full DB backup before applying. Large tables may lock briefly.
--
-- ========== FORWARD ==========

ALTER TABLE `bbtracker2` ADD INDEX `idx_bb_cktid` (`CKTID`);
ALTER TABLE `bbtracker2` ADD INDEX `idx_bb_checklist_po` (`checklist`, `POstatus`);
ALTER TABLE `bbtracker2` ADD INDEX `idx_bb_city` (`City`);
ALTER TABLE `bbtracker2` ADD INDEX `idx_bb_company` (`company`);

ALTER TABLE `operato` ADD INDEX `idx_op_cktid` (`cktid`);
ALTER TABLE `operato` ADD INDEX `idx_op_npdate` (`npdate`);
ALTER TABLE `operato` ADD INDEX `idx_op_paystatus` (`paymentstatus`);

ALTER TABLE `porecord1` ADD INDEX `idx_po_cktid` (`cktid`);
ALTER TABLE `porecord1` ADD INDEX `idx_po_pono` (`pono`);
ALTER TABLE `porecord1` ADD INDEX `idx_po_invoiceno` (`invoiceno`);

ALTER TABLE `porenew` ADD INDEX `idx_porenew_cktid` (`cktid`);

ALTER TABLE `invoicerecord1` ADD INDEX `idx_inv_cktid` (`cktid`);
ALTER TABLE `invoicerecord1` ADD INDEX `idx_inv_no` (`invoiceno`);
ALTER TABLE `invoicerecord1` ADD INDEX `idx_inv_ponumber` (`ponumber`);
ALTER TABLE `invoicerecord1` ADD INDEX `idx_inv_valid` (`invvalid`);
ALTER TABLE `invoicerecord1` ADD INDEX `idx_inv_receive` (`receive_id`);
ALTER TABLE `invoicerecord1` ADD INDEX `idx_inv_date` (`invdate`);

ALTER TABLE `paymentreceive` ADD INDEX `idx_pr_cktid` (`cktid`);
ALTER TABLE `paymentreceive` ADD INDEX `idx_pr_invoice` (`invoiceno`);
ALTER TABLE `paymentreceive` ADD INDEX `idx_pr_date` (`receivingdate`);

ALTER TABLE `payment1` ADD INDEX `idx_p1_cktid` (`cktid`);
ALTER TABLE `payment1` ADD INDEX `idx_p1_date` (`paymentdate`);

ALTER TABLE `linkstatus` ADD INDEX `idx_ls_cktid` (`cktid`);
ALTER TABLE `shifting` ADD INDEX `idx_sh_cktid` (`cktid`);

-- ========== ROLLBACK ==========
-- ALTER TABLE `bbtracker2` DROP INDEX `idx_bb_cktid`, DROP INDEX `idx_bb_checklist_po`, DROP INDEX `idx_bb_city`, DROP INDEX `idx_bb_company`;
-- ALTER TABLE `operato` DROP INDEX `idx_op_cktid`, DROP INDEX `idx_op_npdate`, DROP INDEX `idx_op_paystatus`;
-- ALTER TABLE `porecord1` DROP INDEX `idx_po_cktid`, DROP INDEX `idx_po_pono`, DROP INDEX `idx_po_invoiceno`;
-- ALTER TABLE `porenew` DROP INDEX `idx_porenew_cktid`;
-- ALTER TABLE `invoicerecord1` DROP INDEX `idx_inv_cktid`, DROP INDEX `idx_inv_no`, DROP INDEX `idx_inv_ponumber`, DROP INDEX `idx_inv_valid`, DROP INDEX `idx_inv_receive`, DROP INDEX `idx_inv_date`;
-- ALTER TABLE `paymentreceive` DROP INDEX `idx_pr_cktid`, DROP INDEX `idx_pr_invoice`, DROP INDEX `idx_pr_date`;
-- ALTER TABLE `payment1` DROP INDEX `idx_p1_cktid`, DROP INDEX `idx_p1_date`;
-- ALTER TABLE `linkstatus` DROP INDEX `idx_ls_cktid`;
-- ALTER TABLE `shifting` DROP INDEX `idx_sh_cktid`;
