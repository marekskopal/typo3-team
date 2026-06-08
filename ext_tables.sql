CREATE TABLE tx_msteam_domain_model_member (
    first_name varchar(255) DEFAULT '' NOT NULL,
    last_name varchar(255) DEFAULT '' NOT NULL,
    position varchar(255) DEFAULT '' NOT NULL,
    about mediumtext,
    email varchar(255) DEFAULT '' NOT NULL,
    phone varchar(255) DEFAULT '' NOT NULL,
    linked_in_url varchar(255) DEFAULT '' NOT NULL,
    website_url varchar(255) DEFAULT '' NOT NULL,
    images int(11) unsigned DEFAULT '0' NOT NULL,
    categories int(11) DEFAULT '0' NOT NULL,
    top tinyint(1) DEFAULT '0' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL,
    KEY sorting (sorting),
    KEY top (top)
);
