# Invoice

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Invoice ID — use it for [Get invoice PDF](https://docs.cargoboard.com/reference/prints-invoice-pdf-document). | [optional]
**sequence** | **float** | Sequence number, used as pagination cursor. | [optional]
**status** | **string** | Invoice status. | [optional]
**document_number** | **string** | Invoice number. | [optional]
**document_type** | **string** | Document type. | [optional]
**is_document_completed** | **bool** | The invoice document is completed. | [optional]
**is_document_cancelled** | **bool** | The invoice document is cancelled. | [optional]
**is_document_sent** | **bool** | The invoice has been sent. | [optional]
**document_sent_at** | **\DateTime** | When the invoice was sent. | [optional]
**document_sent_to_emails** | **string[]** | E-mail addresses the invoice was sent to. | [optional]
**is_cancellation_document_sent** | **bool** | A cancellation document has been sent. | [optional]
**cancellation_document_sent_at** | **\DateTime** | When the cancellation document was sent. | [optional]
**cancellation_document_sent_to_emails** | **string[]** | E-mail addresses the cancellation document was sent to. | [optional]
**document_amount_gross** | **float** | Gross invoice amount. | [optional]
**document_amount_gross_eur** | **float** | Gross invoice amount in EUR. | [optional]
**document_amount_net** | **float** | Net invoice amount. | [optional]
**document_amount_net_eur** | **float** | Net invoice amount in EUR. | [optional]
**due_date** | **\DateTime** | Payment due date. | [optional]
**due_in_days** | **float** | Payment term in days. | [optional]
**is_paid** | **bool** | The invoice is paid. | [optional]
**paid_at** | **\DateTime** | Payment date. | [optional]
**payment_amount** | **float** | Paid amount. | [optional]
**payment_amount_eur** | **float** | Paid amount in EUR. | [optional]
**is_cancelled** | **bool** | The invoice is cancelled. | [optional]
**cancelled_at** | **\DateTime** | Cancellation date. | [optional]
**cancellation_amount** | **float** | Cancelled amount. | [optional]
**cancellation_amount_eur** | **float** | Cancelled amount in EUR. | [optional]
**orders** | [**\kruegge82\cargoboard\Model\OrderId[]**](OrderId.md) | Orders covered by this invoice. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
