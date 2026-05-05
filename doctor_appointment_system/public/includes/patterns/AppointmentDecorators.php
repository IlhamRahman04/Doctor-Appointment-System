<?php


interface AppointmentItem {
    public function getCost();
    public function getDescription();
}

class BasicAppointment implements AppointmentItem {
    public function getCost()        { return 500; }
    public function getDescription() { return "Basic appointment"; }
}

class SMSReminder implements AppointmentItem {
    private $item;
    public function __construct(AppointmentItem $item) { $this->item = $item; }
    public function getCost()        { return $this->item->getCost() + 50; }
    public function getDescription() { return $this->item->getDescription() . " + SMS reminder"; }
}

class FollowUpVisit implements AppointmentItem {
    private $item;
    public function __construct(AppointmentItem $item) { $this->item = $item; }
    public function getCost()        { return $this->item->getCost() + 200; }
    public function getDescription() { return $this->item->getDescription() . " + follow-up"; }
}

class LabTests implements AppointmentItem {
    private $item;
    public function __construct(AppointmentItem $item) { $this->item = $item; }
    public function getCost()        { return $this->item->getCost() + 800; }
    public function getDescription() { return $this->item->getDescription() . " + lab tests"; }
}
?>
